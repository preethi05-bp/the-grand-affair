<?php
/**
 * Secure Client Enquiry Submission Handler (WordPress AJAX + POST + Optional External Webhook).
 *
 * Stores submitted enquiries inside WordPress Admin (`tga_enquiry`), sends email
 * notifications via `wp_mail()`, rate-limits repeated submissions per IP, and
 * optionally forwards JSON to an admin-configured API endpoint.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register AJAX endpoints for both logged-out visitors and authenticated users.
 */
add_action( 'wp_ajax_tga_submit_enquiry', 'tga_handle_ajax_enquiry' );
add_action( 'wp_ajax_nopriv_tga_submit_enquiry', 'tga_handle_ajax_enquiry' );

/**
 * Determine visitor IP safely for transient rate limiting.
 *
 * @return string
 */
function tga_get_client_ip_hash(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return md5( $ip . wp_salt( 'nonce' ) );
}

/**
 * Process AJAX enquiry submission cleanly.
 */
function tga_handle_ajax_enquiry(): void {
	if ( ! check_ajax_referer( 'tga_submit_enquiry', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Security verification expired. Please refresh the page and try again.', 'the-grand-affair' ),
			),
			403
		);
	}

	// Rate limit: max 10 enquiry submissions per hour per IP hash.
	$rate_key = 'tga_enq_rate_' . tga_get_client_ip_hash();
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 10 ) {
		wp_send_json_error(
			array(
				'message' => __( 'Multiple recent requests detected. Please wait a short while before submitting again.', 'the-grand-affair' ),
			),
			429
		);
	}

	$fields_cfg = tga_get_option( 'enquiry_fields_config', array() );

	$full_name        = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
	$email            = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone            = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$event_type       = sanitize_text_field( wp_unslash( $_POST['event_type'] ?? '' ) );
	$selected_package = sanitize_text_field( wp_unslash( $_POST['selected_package'] ?? '' ) );
	$preferred_theme  = sanitize_text_field( wp_unslash( $_POST['preferred_theme'] ?? '' ) );
	$flower_color     = sanitize_text_field( wp_unslash( $_POST['flower_color'] ?? '' ) );
	$lighting         = sanitize_text_field( wp_unslash( $_POST['lighting'] ?? '' ) );
	$decor            = sanitize_text_field( wp_unslash( $_POST['decor'] ?? '' ) );
	$event_date       = sanitize_text_field( wp_unslash( $_POST['event_date'] ?? '' ) );
	$location         = sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) );
	$guest_count      = sanitize_text_field( wp_unslash( $_POST['guest_count'] ?? '' ) );
	$budget           = sanitize_text_field( wp_unslash( $_POST['budget'] ?? '' ) );
	$vision           = sanitize_textarea_field( wp_unslash( $_POST['vision'] ?? '' ) );

	// Validate configured required fields dynamically.
	$submitted_values = array(
		'full_name'        => $full_name,
		'email'            => $email,
		'phone'            => $phone,
		'event_type'       => $event_type,
		'selected_package' => $selected_package,
		'preferred_theme'  => $preferred_theme,
		'flower_color'     => $flower_color,
		'lighting'         => $lighting,
		'decor'            => $decor,
		'event_date'       => $event_date,
		'location'         => $location,
		'guest_count'      => $guest_count,
		'budget'           => $budget,
		'vision'           => $vision,
	);

	$invalid_fields = array();
	foreach ( $fields_cfg as $key => $cfg ) {
		if ( empty( $cfg['enabled'] ) ) {
			continue;
		}
		if ( ! empty( $cfg['required'] ) && '' === trim( (string) ( $submitted_values[ $key ] ?? '' ) ) ) {
			$invalid_fields[] = $cfg['label'] ?? $key;
		}
	}

	if ( ! empty( $fields_cfg['email']['enabled'] ) && '' !== $email && ! is_email( $email ) ) {
		$invalid_fields[] = $fields_cfg['email']['label'] ?? __( 'Email Address', 'the-grand-affair' );
	}

	if ( ! empty( $invalid_fields ) ) {
		wp_send_json_error(
			array(
				'message' => sprintf(
					/* translators: %s: comma-separated list of field labels */
					__( 'Please review these required fields: %s.', 'the-grand-affair' ),
					implode( ', ', array_unique( $invalid_fields ) )
				),
			),
			400
		);
	}

	$reference_code = 'TGA-ENQ-' . strtoupper( substr( wp_generate_uuid4(), 0, 8 ) );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'tga_enquiry',
			'post_status' => 'publish',
			'post_title'  => '' !== $full_name ? $full_name : $email,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error(
			array(
				'message' => (string) tga_get_option( 'enquiry_error_message' ),
			),
			500
		);
	}

	update_post_meta( $post_id, '_tga_enq_reference', $reference_code );
	update_post_meta( $post_id, '_tga_enq_email', $email );
	update_post_meta( $post_id, '_tga_enq_phone', $phone );
	update_post_meta( $post_id, '_tga_enq_event_type', $event_type );
	update_post_meta( $post_id, '_tga_enq_package', $selected_package );
	update_post_meta( $post_id, '_tga_enq_theme', $preferred_theme );
	update_post_meta( $post_id, '_tga_enq_flower_color', $flower_color );
	update_post_meta( $post_id, '_tga_enq_lighting', $lighting );
	update_post_meta( $post_id, '_tga_enq_decor', $decor );
	update_post_meta( $post_id, '_tga_enq_event_date', $event_date );
	update_post_meta( $post_id, '_tga_enq_location', $location );
	update_post_meta( $post_id, '_tga_enq_guest_count', $guest_count );
	update_post_meta( $post_id, '_tga_enq_budget', $budget );
	update_post_meta( $post_id, '_tga_enq_vision', $vision );
	update_post_meta( $post_id, '_tga_enq_status', 'new' );

	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	// Send email notification cleanly via wp_mail().
	$recipient = sanitize_email( (string) tga_get_option( 'enquiry_notification_email', '' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) tga_get_option( 'contact_email', '' ) );
	}
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) get_option( 'admin_email' ) );
	}

	$brand_name = tga_get_option( 'brand_name', 'THE GRAND AFFAIR' );
	if ( is_email( $recipient ) ) {
		$subject = sprintf( '[%s] New Private Enquiry %s — %s', $brand_name, $reference_code, $full_name ?: $email );
		$lines   = array(
			"Reference: {$reference_code}",
			"Client Name: {$full_name}",
			"Email: {$email}",
			"Phone: {$phone}",
			"Celebration: {$event_type}",
			"Package: {$selected_package}",
			"Theme: {$preferred_theme}",
			"Flower Palette: {$flower_color}",
			"Lighting: {$lighting}",
			"Decor Focus: {$decor}",
			"Target Date: {$event_date}",
			"Venue / Location: {$location}",
			"Guest Count: {$guest_count}",
			"Budget: {$budget}",
			'',
			'Vision & Requirements:',
			$vision,
		);
		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( is_email( $email ) ) {
			$headers[] = 'Reply-To: ' . $full_name . ' <' . $email . '>';
		}
		wp_mail( $recipient, $subject, implode( "\n", $lines ), $headers );
	}

	// Optional non-blocking sync to an external backend endpoint (if configured in Admin Studio).
	$external_url = esc_url_raw( (string) tga_get_option( 'enquiry_external_api_url', '' ) );
	if ( '' !== $external_url ) {
		wp_remote_post(
			$external_url,
			array(
				'timeout'  => 5,
				'blocking' => false,
				'headers'  => array( 'Content-Type' => 'application/json' ),
				'body'     => wp_json_encode( $submitted_values ),
			)
		);
	}

	wp_send_json_success(
		array(
			'reference' => $reference_code,
			'enquiry'   => $submitted_values,
		)
	);
}

/**
 * Add CSV export action inside WordPress Admin Enquiries view.
 */
function tga_handle_enquiries_csv_export(): void {
	if ( ! isset( $_GET['tga_export_enquiries'] ) || '1' !== $_GET['tga_export_enquiries'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'the-grand-affair' ) );
	}
	check_admin_referer( 'tga_export_enquiries_csv' );

	$enquiries = get_posts(
		array(
			'post_type'      => 'tga_enquiry',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=enquiries-export-' . gmdate( 'Y-m-d' ) . '.csv' );

	$out = fopen( 'php://output', 'w' );
	if ( $out ) {
		fputcsv( $out, array( 'Reference', 'Date', 'Full Name', 'Email', 'Phone', 'Celebration', 'Package', 'Theme', 'Flowers', 'Lighting', 'Decor', 'Target Date', 'Location', 'Guests', 'Budget', 'Status', 'Vision' ) );
		foreach ( $enquiries as $item ) {
			fputcsv(
				$out,
				array(
					get_post_meta( $item->ID, '_tga_enq_reference', true ),
					get_the_date( 'Y-m-d H:i', $item ),
					$item->post_title,
					get_post_meta( $item->ID, '_tga_enq_email', true ),
					get_post_meta( $item->ID, '_tga_enq_phone', true ),
					get_post_meta( $item->ID, '_tga_enq_event_type', true ),
					get_post_meta( $item->ID, '_tga_enq_package', true ),
					get_post_meta( $item->ID, '_tga_enq_theme', true ),
					get_post_meta( $item->ID, '_tga_enq_flower_color', true ),
					get_post_meta( $item->ID, '_tga_enq_lighting', true ),
					get_post_meta( $item->ID, '_tga_enq_decor', true ),
					get_post_meta( $item->ID, '_tga_enq_event_date', true ),
					get_post_meta( $item->ID, '_tga_enq_location', true ),
					get_post_meta( $item->ID, '_tga_enq_guest_count', true ),
					get_post_meta( $item->ID, '_tga_enq_budget', true ),
					get_post_meta( $item->ID, '_tga_enq_status', true ),
					get_post_meta( $item->ID, '_tga_enq_vision', true ),
				)
			);
		}
		fclose( $out );
	}
	exit;
}
add_action( 'admin_init', 'tga_handle_enquiries_csv_export' );
