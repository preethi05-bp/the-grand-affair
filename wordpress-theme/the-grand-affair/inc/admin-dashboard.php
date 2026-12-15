<?php
/**
 * Client-Friendly Admin Hub ("Grand Affair Studio") organizing all 10 theme settings panels.
 *
 * Non-technical clients can replace logos, palettes, fonts, hero video/imagery,
 * reorder/hide/show homepage sections, manage CPTs, customize enquiry fields,
 * and run one-click demo import from a clear WordPress Admin interface.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register top-level Grand Affair Studio admin page.
 */
function tga_register_admin_menu(): void {
	add_menu_page(
		__( 'Atelier Studio', 'the-grand-affair' ),
		__( 'Atelier Studio', 'the-grand-affair' ),
		'manage_options',
		'tga-studio',
		'tga_render_admin_dashboard',
		'dashicons-art',
		2
	);
}
add_action( 'admin_menu', 'tga_register_admin_menu' );

/**
 * Save settings submitted from Atelier Studio safely.
 */
function tga_process_admin_settings_save(): void {
	if ( ! isset( $_POST['tga_studio_action'] ) || 'save_options' !== $_POST['tga_studio_action'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized access.', 'the-grand-affair' ) );
	}
	check_admin_referer( 'tga_save_studio_options', 'tga_studio_nonce' );

	$current = tga_get_options();
	$tab     = sanitize_key( wp_unslash( $_POST['tga_active_tab'] ?? 'branding' ) );
	$raw     = isset( $_POST['tga'] ) && is_array( $_POST['tga'] ) ? wp_unslash( $_POST['tga'] ) : array();

	if ( 'branding' === $tab ) {
		$current['brand_name']                    = sanitize_text_field( $raw['brand_name'] ?? '' );
		$current['brand_monogram']                = sanitize_text_field( $raw['brand_monogram'] ?? '' );
		$current['brand_tagline']                 = sanitize_text_field( $raw['brand_tagline'] ?? '' );
		$current['brand_cities']                  = sanitize_text_field( $raw['brand_cities'] ?? '' );
		$current['header_cta_text']               = sanitize_text_field( $raw['header_cta_text'] ?? '' );
		$current['header_cta_url']                = esc_url_raw( $raw['header_cta_url'] ?? '' );
		$current['header_transparent_home']       = ! empty( $raw['header_transparent_home'] );
		$current['footer_commission_eyebrow']     = sanitize_text_field( $raw['footer_commission_eyebrow'] ?? '' );
		$current['footer_commission_headline']    = sanitize_text_field( $raw['footer_commission_headline'] ?? '' );
		$current['footer_commission_description'] = sanitize_textarea_field( $raw['footer_commission_description'] ?? '' );
		$current['footer_commission_cta_text']    = sanitize_text_field( $raw['footer_commission_cta_text'] ?? '' );
		$current['footer_commission_cta_url']     = esc_url_raw( $raw['footer_commission_cta_url'] ?? '' );
		$current['footer_copyright']              = sanitize_text_field( $raw['footer_copyright'] ?? '' );
		$current['footer_craft_note']             = sanitize_text_field( $raw['footer_craft_note'] ?? '' );

		if ( isset( $raw['site_logo_id'] ) ) {
			set_theme_mod( 'custom_logo', absint( $raw['site_logo_id'] ) );
		}
	} elseif ( 'design' === $tab ) {
		$current['color_bg_ivory']          = sanitize_hex_color( $raw['color_bg_ivory'] ?? '' ) ?: '#FAF7F2';
		$current['color_bg_champagne']      = sanitize_hex_color( $raw['color_bg_champagne'] ?? '' ) ?: '#EFE7DA';
		$current['color_primary']           = sanitize_hex_color( $raw['color_primary'] ?? '' ) ?: '#4A1822';
		$current['color_primary_deep']      = sanitize_hex_color( $raw['color_primary_deep'] ?? '' ) ?: '#2E0D14';
		$current['color_accent_gold']       = sanitize_hex_color( $raw['color_accent_gold'] ?? '' ) ?: '#A68446';
		$current['color_accent_gold_light'] = sanitize_hex_color( $raw['color_accent_gold_light'] ?? '' ) ?: '#C6A86E';
		$current['color_ink']               = sanitize_hex_color( $raw['color_ink'] ?? '' ) ?: '#1C1716';
		$current['font_heading']            = sanitize_text_field( $raw['font_heading'] ?? 'Cormorant Garamond' );
		$current['font_body']               = sanitize_text_field( $raw['font_body'] ?? 'Plus Jakarta Sans' );
		$current['border_radius_btn']       = max( 0, min( 40, (int) ( $raw['border_radius_btn'] ?? 0 ) ) );
		$current['border_radius_card']      = max( 0, min( 32, (int) ( $raw['border_radius_card'] ?? 0 ) ) );
		$current['container_max_width']     = max( 1040, min( 1680, (int) ( $raw['container_max_width'] ?? 1320 ) ) );
		$spacing                            = sanitize_key( $raw['section_spacing'] ?? 'editorial' );
		$current['section_spacing']         = in_array( $spacing, array( 'compact', 'editorial', 'expansive' ), true ) ? $spacing : 'editorial';
	} elseif ( 'homepage' === $tab ) {
		$known_sections = array( 'hero', 'about', 'events', 'themes', 'experience', 'packages', 'gallery', 'testimonials', 'contact' );
		$submitted_ord  = isset( $raw['home_section_order'] ) && is_array( $raw['home_section_order'] ) ? $raw['home_section_order'] : $known_sections;
		$clean_order    = array();
		foreach ( $submitted_ord as $sec ) {
			$sec = sanitize_key( $sec );
			if ( in_array( $sec, $known_sections, true ) && ! in_array( $sec, $clean_order, true ) ) {
				$clean_order[] = $sec;
			}
		}
		foreach ( $known_sections as $sec ) {
			if ( ! in_array( $sec, $clean_order, true ) ) {
				$clean_order[] = $sec;
			}
		}
		$current['home_section_order'] = $clean_order;

		$enabled_map = array();
		foreach ( $known_sections as $sec ) {
			$enabled_map[ $sec ] = ! empty( $raw['home_section_enabled'][ $sec ] );
		}
		$current['home_section_enabled'] = $enabled_map;

		$current['hero_top_label']          = sanitize_text_field( $raw['hero_top_label'] ?? '' );
		$current['hero_eyebrow']            = sanitize_text_field( $raw['hero_eyebrow'] ?? '' );
		$current['hero_headline_line1']     = sanitize_text_field( $raw['hero_headline_line1'] ?? '' );
		$current['hero_headline_line2']     = sanitize_text_field( $raw['hero_headline_line2'] ?? '' );
		$current['hero_description']        = sanitize_textarea_field( $raw['hero_description'] ?? '' );
		$media_type                         = sanitize_key( $raw['hero_media_type'] ?? 'video' );
		$current['hero_media_type']         = in_array( $media_type, array( 'video', 'image', 'gradient' ), true ) ? $media_type : 'video';
		$current['hero_video_url']          = esc_url_raw( $raw['hero_video_url'] ?? '' );
		$current['hero_image_url']          = esc_url_raw( $raw['hero_image_url'] ?? '' );
		$current['hero_overlay_opacity']    = max( 5, min( 90, (int) ( $raw['hero_overlay_opacity'] ?? 55 ) ) );
		$current['hero_primary_cta_text']   = sanitize_text_field( $raw['hero_primary_cta_text'] ?? '' );
		$current['hero_primary_cta_url']    = esc_url_raw( $raw['hero_primary_cta_url'] ?? '' );
		$current['hero_secondary_cta_text'] = sanitize_text_field( $raw['hero_secondary_cta_text'] ?? '' );
		$current['hero_secondary_cta_url']  = esc_url_raw( $raw['hero_secondary_cta_url'] ?? '' );
		$current['hero_scroll_label']       = sanitize_text_field( $raw['hero_scroll_label'] ?? '' );
		$current['hero_enable_parallax']    = ! empty( $raw['hero_enable_parallax'] );
		$current['hero_enable_animations']  = ! empty( $raw['hero_enable_animations'] );

		$current['about_eyebrow']     = sanitize_text_field( $raw['about_eyebrow'] ?? '' );
		$current['about_heading']     = sanitize_text_field( $raw['about_heading'] ?? '' );
		$current['about_italic_word'] = sanitize_text_field( $raw['about_italic_word'] ?? '' );
		$current['about_lead']        = sanitize_textarea_field( $raw['about_lead'] ?? '' );
		$current['about_body']        = sanitize_textarea_field( $raw['about_body'] ?? '' );
		$current['about_image_id']    = absint( $raw['about_image_id'] ?? 0 );
		$current['about_caption']     = sanitize_text_field( $raw['about_caption'] ?? '' );
		$current['about_cta_text']    = sanitize_text_field( $raw['about_cta_text'] ?? '' );
		$current['about_cta_url']     = esc_url_raw( $raw['about_cta_url'] ?? '' );
		$current['about_page_eyebrow']          = sanitize_text_field( $raw['about_page_eyebrow'] ?? '' );
		$current['about_page_heading']          = sanitize_text_field( $raw['about_page_heading'] ?? '' );
		$current['about_page_description']      = sanitize_textarea_field( $raw['about_page_description'] ?? '' );
		$current['about_story_eyebrow']          = sanitize_text_field( $raw['about_story_eyebrow'] ?? '' );
		$current['about_story_heading']          = sanitize_text_field( $raw['about_story_heading'] ?? '' );
		$current['about_mission_heading']        = sanitize_text_field( $raw['about_mission_heading'] ?? '' );
		$current['about_mission']                = sanitize_textarea_field( $raw['about_mission'] ?? '' );
		$current['about_vision_heading']         = sanitize_text_field( $raw['about_vision_heading'] ?? '' );
		$current['about_vision']                 = sanitize_textarea_field( $raw['about_vision'] ?? '' );
		$current['about_philosophy_eyebrow']     = sanitize_text_field( $raw['about_philosophy_eyebrow'] ?? '' );
		$current['about_philosophy_heading']     = sanitize_text_field( $raw['about_philosophy_heading'] ?? '' );
		$current['about_philosophy_description'] = sanitize_textarea_field( $raw['about_philosophy_description'] ?? '' );
		$current['about_approach_eyebrow']       = sanitize_text_field( $raw['about_approach_eyebrow'] ?? '' );
		$current['about_approach_heading']       = sanitize_text_field( $raw['about_approach_heading'] ?? '' );
		$current['about_approach_description']   = sanitize_textarea_field( $raw['about_approach_description'] ?? '' );
		$current['about_next_step_eyebrow']      = sanitize_text_field( $raw['about_next_step_eyebrow'] ?? '' );
		$current['about_next_step_heading']      = sanitize_text_field( $raw['about_next_step_heading'] ?? '' );
		$current['about_experience_cta_text']    = sanitize_text_field( $raw['about_experience_cta_text'] ?? '' );
		$current['about_contact_cta_text']       = sanitize_text_field( $raw['about_contact_cta_text'] ?? '' );

		foreach ( array( 'events', 'themes', 'exp', 'packages' ) as $prefix ) {
			$current[ "{$prefix}_eyebrow" ]     = sanitize_text_field( $raw[ "{$prefix}_eyebrow" ] ?? '' );
			$current[ "{$prefix}_heading" ]     = sanitize_text_field( $raw[ "{$prefix}_heading" ] ?? '' );
			$current[ "{$prefix}_italic_word" ] = sanitize_text_field( $raw[ "{$prefix}_italic_word" ] ?? '' );
			$current[ "{$prefix}_description" ] = sanitize_textarea_field( $raw[ "{$prefix}_description" ] ?? '' );
			if ( isset( $raw[ "{$prefix}_cta_text" ] ) ) {
				$current[ "{$prefix}_cta_text" ] = sanitize_text_field( $raw[ "{$prefix}_cta_text" ] );
			}
		}
		foreach ( array( 'gallery', 'contact_cta' ) as $prefix ) {
			$current[ "{$prefix}_eyebrow" ]     = sanitize_text_field( $raw[ "{$prefix}_eyebrow" ] ?? '' );
			$current[ "{$prefix}_heading" ]     = sanitize_text_field( $raw[ "{$prefix}_heading" ] ?? '' );
			$current[ "{$prefix}_description" ] = sanitize_textarea_field( $raw[ "{$prefix}_description" ] ?? '' );
			$text_key                           = 'contact_cta' === $prefix ? 'contact_cta_text' : "{$prefix}_cta_text";
			$url_key                            = 'contact_cta' === $prefix ? 'contact_cta_url' : "{$prefix}_cta_url";
			$current[ $text_key ]               = sanitize_text_field( $raw[ $text_key ] ?? '' );
			$current[ $url_key ]                = esc_url_raw( $raw[ $url_key ] ?? '' );
		}

		// Pillars repeater.
		$pillars = array();
		if ( ! empty( $raw['pillars'] ) && is_array( $raw['pillars'] ) ) {
			foreach ( $raw['pillars'] as $idx => $pillar ) {
				$title = sanitize_text_field( $pillar['title'] ?? '' );
				if ( '' === $title ) {
					continue;
				}
				$pillars[] = array(
					'number'      => sanitize_text_field( $pillar['number'] ?? sprintf( '%02d', $idx + 1 ) ),
					'title'       => $title,
					'description' => sanitize_textarea_field( $pillar['description'] ?? '' ),
				);
			}
		}
		if ( ! empty( $pillars ) ) {
			$current['philosophy_pillars'] = $pillars;
		}

		$metrics = array();
		if ( isset( $raw['about_metrics'] ) && is_array( $raw['about_metrics'] ) ) {
			foreach ( $raw['about_metrics'] as $metric ) {
				$value = sanitize_text_field( $metric['value'] ?? '' );
				$label = sanitize_text_field( $metric['label'] ?? '' );
				if ( '' !== $value || '' !== $label ) {
					$metrics[] = array( 'value' => $value, 'label' => $label );
				}
			}
		}
		$current['about_page_metrics'] = $metrics;

		$approach = array();
		if ( isset( $raw['planning_approach'] ) && is_array( $raw['planning_approach'] ) ) {
			foreach ( $raw['planning_approach'] as $step ) {
				$title = sanitize_text_field( $step['title'] ?? '' );
				if ( '' !== $title ) {
					$approach[] = array(
						'phase'  => sanitize_text_field( $step['phase'] ?? '' ),
						'title'  => $title,
						'detail' => sanitize_textarea_field( $step['detail'] ?? '' ),
					);
				}
			}
		}
		$current['planning_approach'] = $approach;

		// Testimonials repeater.
		$testimonials = array();
		if ( ! empty( $raw['testimonials'] ) && is_array( $raw['testimonials'] ) ) {
			foreach ( $raw['testimonials'] as $item ) {
				$quote = sanitize_textarea_field( $item['quote'] ?? '' );
				if ( '' === $quote ) {
					continue;
				}
				$testimonials[] = array(
					'quote'  => $quote,
					'author' => sanitize_text_field( $item['author'] ?? '' ),
					'event'  => sanitize_text_field( $item['event'] ?? '' ),
				);
			}
		}
		$current['testimonials'] = $testimonials;
	} elseif ( 'contact' === $tab ) {
		$current['contact_primary_title']     = sanitize_text_field( $raw['contact_primary_title'] ?? '' );
		$current['contact_address']           = sanitize_text_field( $raw['contact_address'] ?? '' );
		$current['contact_secondary_title']   = sanitize_text_field( $raw['contact_secondary_title'] ?? '' );
		$current['contact_secondary_address'] = sanitize_text_field( $raw['contact_secondary_address'] ?? '' );
		$current['contact_phone']             = sanitize_text_field( $raw['contact_phone'] ?? '' );
		$current['contact_secondary_phone']   = sanitize_text_field( $raw['contact_secondary_phone'] ?? '' );
		$current['contact_email']             = sanitize_email( $raw['contact_email'] ?? '' );
		$current['contact_hours']             = sanitize_text_field( $raw['contact_hours'] ?? '' );
		$current['social_instagram']          = esc_url_raw( $raw['social_instagram'] ?? '' );
		$current['social_pinterest']          = esc_url_raw( $raw['social_pinterest'] ?? '' );
		$current['social_linkedin']           = esc_url_raw( $raw['social_linkedin'] ?? '' );
	} elseif ( 'enquiries' === $tab ) {
		$current['enquiry_form_eyebrow']       = sanitize_text_field( $raw['enquiry_form_eyebrow'] ?? '' );
		$current['enquiry_form_heading']       = sanitize_text_field( $raw['enquiry_form_heading'] ?? '' );
		$current['enquiry_submit_text']        = sanitize_text_field( $raw['enquiry_submit_text'] ?? '' );
		$current['enquiry_privacy_note']       = sanitize_text_field( $raw['enquiry_privacy_note'] ?? '' );
		$current['enquiry_success_heading']    = sanitize_text_field( $raw['enquiry_success_heading'] ?? '' );
		$current['enquiry_success_message']    = sanitize_textarea_field( $raw['enquiry_success_message'] ?? '' );
		$current['enquiry_error_message']      = sanitize_text_field( $raw['enquiry_error_message'] ?? '' );
		$current['enquiry_notification_email'] = sanitize_email( $raw['enquiry_notification_email'] ?? '' );
		$current['enquiry_external_api_url']   = esc_url_raw( $raw['enquiry_external_api_url'] ?? '' );

		$defaults_fields = tga_get_default_options()['enquiry_fields_config'];
		$clean_fields    = array();
		foreach ( $defaults_fields as $field_key => $field_def ) {
			$item_in                    = $raw['enquiry_fields_config'][ $field_key ] ?? array();
			$clean_fields[ $field_key ] = array(
				'label'    => sanitize_text_field( $item_in['label'] ?? $field_def['label'] ),
				'enabled'  => ! empty( $item_in['enabled'] ),
				'required' => ! empty( $item_in['required'] ),
			);
		}
		$current['enquiry_fields_config'] = $clean_fields;
	} elseif ( 'chatbot' === $tab ) {
		$current['chatbot_enabled']           = ! empty( $raw['chatbot_enabled'] );
		$current['chatbot_wordmark']          = sanitize_text_field( $raw['chatbot_wordmark'] ?? '' );
		$current['chatbot_subtitle']          = sanitize_text_field( $raw['chatbot_subtitle'] ?? '' );
		$current['chatbot_tooltip']           = sanitize_text_field( $raw['chatbot_tooltip'] ?? '' );
		$current['chatbot_welcome_title']     = sanitize_text_field( $raw['chatbot_welcome_title'] ?? '' );
		$current['chatbot_welcome_subtitle']  = sanitize_textarea_field( $raw['chatbot_welcome_subtitle'] ?? '' );
		$current['chatbot_input_placeholder'] = sanitize_text_field( $raw['chatbot_input_placeholder'] ?? '' );
		$current['chatbot_prompts_label']     = sanitize_text_field( $raw['chatbot_prompts_label'] ?? '' );

		// Store webhook URL strictly server-side; blank preserves existing unless explicit clear is checked.
		if ( ! empty( $raw['chatbot_clear_webhook'] ) ) {
			$current['chatbot_webhook_url'] = '';
		} elseif ( ! empty( $raw['chatbot_webhook_url'] ) ) {
			$candidate_url = esc_url_raw( trim( (string) $raw['chatbot_webhook_url'] ), array( 'http', 'https' ) );
			if ( '' !== $candidate_url ) {
				$current['chatbot_webhook_url'] = $candidate_url;
			}
		}

		$raw_prompts   = (string) ( $raw['chatbot_prompts_text'] ?? '' );
		$lines         = preg_split( '/\r\n|\r|\n/', $raw_prompts );
		$clean_prompts = array();
		if ( is_array( $lines ) ) {
			foreach ( $lines as $line ) {
				$line = trim( sanitize_text_field( $line ) );
				if ( '' !== $line ) {
					$clean_prompts[] = $line;
				}
			}
		}
		$current['chatbot_prompts'] = $clean_prompts;
	}

	update_option( 'tga_theme_options', $current );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'tga-studio',
				'tab'     => $tab,
				'updated' => '1',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'tga_process_admin_settings_save' );

/**
 * Render Client-Friendly Atelier Studio Dashboard Page.
 */
function tga_render_admin_dashboard(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opts       = tga_get_options();
	$active_tab = sanitize_key( wp_unslash( $_GET['tab'] ?? 'overview' ) );
	$tabs       = array(
		'overview'  => __( 'Overview & Demo Import', 'the-grand-affair' ),
		'branding'  => __( 'Branding, Header & Footer', 'the-grand-affair' ),
		'design'    => __( 'Global Design Tokens', 'the-grand-affair' ),
		'homepage'  => __( 'Homepage Builder', 'the-grand-affair' ),
		'pages'     => __( 'Pages & Content Hub', 'the-grand-affair' ),
		'contact'   => __( 'Contact & Socials', 'the-grand-affair' ),
		'enquiries' => __( 'Enquiry Form & Emails', 'the-grand-affair' ),
		'chatbot'   => __( 'Concierge Chatbot', 'the-grand-affair' ),
	);
	?>
	<div class="wrap tga-studio-wrap">
		<div class="tga-studio-header">
			<div>
				<span class="tga-studio-eyebrow"><?php esc_html_e( 'Client Experience Control Center', 'the-grand-affair' ); ?></span>
				<h1><?php echo esc_html( $opts['brand_name'] ?: __( 'Atelier Studio', 'the-grand-affair' ) ); ?></h1>
			</div>
			<div class="tga-studio-header__actions">
				<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open Live Customizer', 'the-grand-affair' ); ?></a>
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noreferrer"><?php esc_html_e( 'View Website', 'the-grand-affair' ); ?></a>
			</div>
		</div>

		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved and applied cleanly to the storefront.', 'the-grand-affair' ); ?></p></div>
		<?php endif; ?>

		<?php if ( isset( $_GET['imported'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Demo website structure, pages, menus, services, packages, gallery items, and 360° themes have been imported!', 'the-grand-affair' ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper tga-studio-tabs">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tga-studio&tab=' . $slug ) ); ?>" class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="tga-studio-body">
			<?php if ( 'overview' === $active_tab ) : ?>
				<?php tga_render_tab_overview( $opts ); ?>
			<?php elseif ( 'pages' === $active_tab ) : ?>
				<?php tga_render_tab_pages(); ?>
			<?php else : ?>
				<form method="post" action="">
					<?php wp_nonce_field( 'tga_save_studio_options', 'tga_studio_nonce' ); ?>
					<input type="hidden" name="tga_studio_action" value="save_options" />
					<input type="hidden" name="tga_active_tab" value="<?php echo esc_attr( $active_tab ); ?>" />

					<?php
					if ( 'branding' === $active_tab ) {
						tga_render_tab_branding( $opts );
					} elseif ( 'design' === $active_tab ) {
						tga_render_tab_design( $opts );
					} elseif ( 'homepage' === $active_tab ) {
						tga_render_tab_homepage( $opts );
					} elseif ( 'contact' === $active_tab ) {
						tga_render_tab_contact( $opts );
					} elseif ( 'enquiries' === $active_tab ) {
						tga_render_tab_enquiries( $opts );
					} elseif ( 'chatbot' === $active_tab ) {
						tga_render_tab_chatbot( $opts );
					}
					?>

					<p class="submit">
						<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Save Changes', 'the-grand-affair' ); ?></button>
					</p>
				</form>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render Overview & 1-Click Demo Importer tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_overview( array $opts ): void {
	$svc_count = wp_count_posts( 'tga_service' )->publish ?? 0;
	$thm_count = wp_count_posts( 'tga_theme' )->publish ?? 0;
	$gal_count = wp_count_posts( 'tga_gallery' )->publish ?? 0;
	$enq_count = wp_count_posts( 'tga_enquiry' )->publish ?? 0;
	?>
	<div class="tga-dashboard-cards">
		<div class="tga-card">
			<h3><?php esc_html_e( '1. One-Click Complete Site Setup', 'the-grand-affair' ); ?></h3>
			<p><?php esc_html_e( 'Automatically create Home, About, Services, Themes, 360° Experience, Packages, Gallery, and Contact pages, assign navigation menus, import media into the Media Library, and populate default Services, Packages, Gallery photos, and 6 interactive 360° Themes.', 'the-grand-affair' ); ?></p>
			<form method="post" action="">
				<?php wp_nonce_field( 'tga_run_demo_import', 'tga_demo_import_nonce' ); ?>
				<input type="hidden" name="tga_studio_action" value="import_demo" />
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Import Complete Demo Content & Setup Site', 'the-grand-affair' ); ?></button>
			</form>
		</div>

		<div class="tga-card">
			<h3><?php esc_html_e( '2. Manage Services, Gallery & 360° Worlds', 'the-grand-affair' ); ?></h3>
			<ul class="tga-quick-counts">
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tga_service' ) ); ?>"><strong><?php echo (int) $svc_count; ?></strong> <?php esc_html_e( 'Published Services & Events →', 'the-grand-affair' ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tga_package' ) ); ?>"><strong><?php echo (int) ( wp_count_posts( 'tga_package' )->publish ?? 0 ); ?></strong> <?php esc_html_e( 'Planning Packages →', 'the-grand-affair' ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tga_gallery' ) ); ?>"><strong><?php echo (int) $gal_count; ?></strong> <?php esc_html_e( 'Gallery Showcase Items →', 'the-grand-affair' ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tga_theme' ) ); ?>"><strong><?php echo (int) $thm_count; ?></strong> <?php esc_html_e( '360° Interactive Event Themes →', 'the-grand-affair' ); ?></a></li>
			</ul>
		</div>

		<div class="tga-card">
			<h3><?php esc_html_e( '3. Client Enquiries Inbox', 'the-grand-affair' ); ?></h3>
			<p><?php printf( esc_html__( 'You currently have %d stored celebration enquiries.', 'the-grand-affair' ), (int) $enq_count ); ?></p>
			<p>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=tga_enquiry' ) ); ?>"><?php esc_html_e( 'Open Enquiries Inbox', 'the-grand-affair' ); ?></a>
				<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?tga_export_enquiries=1' ), 'tga_export_enquiries_csv' ) ); ?>"><?php esc_html_e( 'Export CSV', 'the-grand-affair' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Render Website Branding, Logo, Header & Footer tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_branding( array $opts ): void {
	$logo_id  = (int) get_theme_mod( 'custom_logo', 0 );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Brand Identity & Logo', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Upload Custom Logo', 'the-grand-affair' ); ?></th>
				<td>
					<input type="hidden" id="tga_site_logo_id" name="tga[site_logo_id]" value="<?php echo esc_attr( $logo_id ); ?>" />
					<div class="tga-media-preview-box">
						<img id="tga_site_logo_preview" src="<?php echo esc_url( $logo_url ); ?>" style="<?php echo $logo_url ? 'max-height:70px;' : 'display:none;'; ?>" alt="" />
					</div>
					<button type="button" class="button tga-upload-media" data-id-target="#tga_site_logo_id" data-preview="#tga_site_logo_preview" data-type="image"><?php esc_html_e( 'Choose Logo from Media Library', 'the-grand-affair' ); ?></button>
					<button type="button" class="button-link-delete tga-clear-media" data-id-target="#tga_site_logo_id" data-preview="#tga_site_logo_preview"><?php esc_html_e( 'Remove Logo', 'the-grand-affair' ); ?></button>
					<p class="description"><?php esc_html_e( 'For Favicon / Site Icon, visit Appearance → Customize → Site Identity.', 'the-grand-affair' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label for="tga_brand_name"><?php esc_html_e( 'Business / Brand Name', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_brand_name" name="tga[brand_name]" value="<?php echo esc_attr( $opts['brand_name'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_brand_monogram"><?php esc_html_e( 'Monogram Crest (Shown if no logo)', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_brand_monogram" name="tga[brand_monogram]" value="<?php echo esc_attr( $opts['brand_monogram'] ); ?>" class="small-text" maxlength="4" /></td>
			</tr>
			<tr>
				<th><label for="tga_brand_tagline"><?php esc_html_e( 'Brand Tagline', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_brand_tagline" name="tga[brand_tagline]" value="<?php echo esc_attr( $opts['brand_tagline'] ); ?>" class="large-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_brand_cities"><?php esc_html_e( 'Service Cities / Regions', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_brand_cities" name="tga[brand_cities]" value="<?php echo esc_attr( $opts['brand_cities'] ); ?>" class="large-text" /></td>
			</tr>
		</table>

		<h2><?php esc_html_e( 'Header & Footer', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Hero Transparent Navbar', 'the-grand-affair' ); ?></th>
				<td><label><input type="checkbox" name="tga[header_transparent_home]" value="1" <?php checked( ! empty( $opts['header_transparent_home'] ) ); ?> /> <?php esc_html_e( 'Overlay navigation seamlessly over the homepage hero until scroll', 'the-grand-affair' ); ?></label></td>
			</tr>
			<tr>
				<th><label for="tga_header_cta_text"><?php esc_html_e( 'Header Action Button Text', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_header_cta_text" name="tga[header_cta_text]" value="<?php echo esc_attr( $opts['header_cta_text'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_header_cta_url"><?php esc_html_e( 'Header Action Custom Link (Optional)', 'the-grand-affair' ); ?></label></th>
				<td><input type="url" id="tga_header_cta_url" name="tga[header_cta_url]" value="<?php echo esc_url( $opts['header_cta_url'] ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'Leave blank to link automatically to Contact page', 'the-grand-affair' ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="tga_footer_commission_eyebrow"><?php esc_html_e( 'Footer Invitation Eyebrow', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_footer_commission_eyebrow" name="tga[footer_commission_eyebrow]" value="<?php echo esc_attr( $opts['footer_commission_eyebrow'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_footer_commission_headline"><?php esc_html_e( 'Footer Headline (*italics supported*)', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_footer_commission_headline" name="tga[footer_commission_headline]" value="<?php echo esc_attr( $opts['footer_commission_headline'] ); ?>" class="large-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_footer_commission_description"><?php esc_html_e( 'Footer Description', 'the-grand-affair' ); ?></label></th>
				<td><textarea id="tga_footer_commission_description" name="tga[footer_commission_description]" rows="3" class="large-text"><?php echo esc_textarea( $opts['footer_commission_description'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="tga_footer_commission_cta_text"><?php esc_html_e( 'Footer CTA Button Text', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_footer_commission_cta_text" name="tga[footer_commission_cta_text]" value="<?php echo esc_attr( $opts['footer_commission_cta_text'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_footer_copyright"><?php esc_html_e( 'Copyright Text ({year} & {brand})', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_footer_copyright" name="tga[footer_copyright]" value="<?php echo esc_attr( $opts['footer_copyright'] ); ?>" class="large-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_footer_craft_note"><?php esc_html_e( 'Right Footer Note', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_footer_craft_note" name="tga[footer_craft_note]" value="<?php echo esc_attr( $opts['footer_craft_note'] ); ?>" class="large-text" /></td>
			</tr>
		</table>
	</div>
	<?php
}

/**
 * Render Global Colors, Typography, Radius & Spacing tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_design( array $opts ): void {
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Color Palette', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr><th><?php esc_html_e( 'Page Background (Warm Ivory)', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_bg_ivory]" value="<?php echo esc_attr( $opts['color_bg_ivory'] ); ?>" class="tga-color-picker" data-default-color="#FAF7F2" /></td></tr>
			<tr><th><?php esc_html_e( 'Alternate Section Surface (Champagne)', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_bg_champagne]" value="<?php echo esc_attr( $opts['color_bg_champagne'] ); ?>" class="tga-color-picker" data-default-color="#EFE7DA" /></td></tr>
			<tr><th><?php esc_html_e( 'Primary Accent (Burgundy)', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_primary]" value="<?php echo esc_attr( $opts['color_primary'] ); ?>" class="tga-color-picker" data-default-color="#4A1822" /></td></tr>
			<tr><th><?php esc_html_e( 'Deep Accent / Dark Bands', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_primary_deep]" value="<?php echo esc_attr( $opts['color_primary_deep'] ); ?>" class="tga-color-picker" data-default-color="#2E0D14" /></td></tr>
			<tr><th><?php esc_html_e( 'Secondary Metallic Accent (Gold)', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_accent_gold]" value="<?php echo esc_attr( $opts['color_accent_gold'] ); ?>" class="tga-color-picker" data-default-color="#A68446" /></td></tr>
			<tr><th><?php esc_html_e( 'Light Metallic Accent', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_accent_gold_light]" value="<?php echo esc_attr( $opts['color_accent_gold_light'] ); ?>" class="tga-color-picker" data-default-color="#C6A86E" /></td></tr>
			<tr><th><?php esc_html_e( 'Primary Text Ink', 'the-grand-affair' ); ?></th><td><input type="text" name="tga[color_ink]" value="<?php echo esc_attr( $opts['color_ink'] ); ?>" class="tga-color-picker" data-default-color="#1C1716" /></td></tr>
		</table>

		<h2><?php esc_html_e( 'Typography, Radius & Spacing', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><label for="tga_font_heading"><?php esc_html_e( 'Display Serif Font', 'the-grand-affair' ); ?></label></th>
				<td>
					<select id="tga_font_heading" name="tga[font_heading]">
						<?php foreach ( array( 'Cormorant Garamond', 'Playfair Display', 'Cinzel', 'EB Garamond', 'Bodoni Moda' ) as $f ) : ?>
							<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opts['font_heading'], $f ); ?>><?php echo esc_html( $f ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="tga_font_body"><?php esc_html_e( 'Body Sans Font', 'the-grand-affair' ); ?></label></th>
				<td>
					<select id="tga_font_body" name="tga[font_body]">
						<?php foreach ( array( 'Plus Jakarta Sans', 'Inter', 'DM Sans', 'Work Sans', 'Lora' ) as $f ) : ?>
							<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opts['font_body'], $f ); ?>><?php echo esc_html( $f ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="tga_border_radius_btn"><?php esc_html_e( 'Button Border Radius (px)', 'the-grand-affair' ); ?></label></th>
				<td><input type="number" id="tga_border_radius_btn" name="tga[border_radius_btn]" value="<?php echo (int) $opts['border_radius_btn']; ?>" min="0" max="40" class="small-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_border_radius_card"><?php esc_html_e( 'Card / Frame Border Radius (px)', 'the-grand-affair' ); ?></label></th>
				<td><input type="number" id="tga_border_radius_card" name="tga[border_radius_card]" value="<?php echo (int) $opts['border_radius_card']; ?>" min="0" max="32" class="small-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_container_max_width"><?php esc_html_e( 'Max Layout Container Width (px)', 'the-grand-affair' ); ?></label></th>
				<td><input type="number" id="tga_container_max_width" name="tga[container_max_width]" value="<?php echo (int) $opts['container_max_width']; ?>" min="1040" max="1680" class="small-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_section_spacing"><?php esc_html_e( 'Editorial Section Rhythm', 'the-grand-affair' ); ?></label></th>
				<td>
					<select id="tga_section_spacing" name="tga[section_spacing]">
						<option value="compact" <?php selected( $opts['section_spacing'], 'compact' ); ?>><?php esc_html_e( 'Compact', 'the-grand-affair' ); ?></option>
						<option value="editorial" <?php selected( $opts['section_spacing'], 'editorial' ); ?>><?php esc_html_e( 'Editorial Default', 'the-grand-affair' ); ?></option>
						<option value="expansive" <?php selected( $opts['section_spacing'], 'expansive' ); ?>><?php esc_html_e( 'Expansive Luxury', 'the-grand-affair' ); ?></option>
					</select>
				</td>
			</tr>
		</table>
	</div>
	<?php
}

/**
 * Render Homepage Builder & Hero Studio tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_homepage( array $opts ): void {
	$section_labels = array(
		'hero'         => __( 'Cinematic Animated Hero', 'the-grand-affair' ),
		'about'        => __( 'About the Atelier & Philosophy Pillars', 'the-grand-affair' ),
		'events'       => __( 'Services & Celebrations Portfolio', 'the-grand-affair' ),
		'themes'       => __( 'Signature Themes Showcase', 'the-grand-affair' ),
		'experience'   => __( 'Interactive 360° Studio Experience', 'the-grand-affair' ),
		'packages'     => __( 'Planning Packages Grid', 'the-grand-affair' ),
		'gallery'      => __( 'Curated Celebration Gallery', 'the-grand-affair' ),
		'testimonials' => __( 'Client Testimonials', 'the-grand-affair' ),
		'contact'      => __( 'Contact Invitation', 'the-grand-affair' ),
	);
	$about_img_url = ! empty( $opts['about_image_id'] ) ? wp_get_attachment_image_url( (int) $opts['about_image_id'], 'medium' ) : ( TGA_THEME_URI . '/assets/images/atelier-design.jpg' );
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Section Visibility & Display Order', 'the-grand-affair' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Toggle visibility and use the Move Up / Move Down buttons to reorder sections cleanly on the Homepage.', 'the-grand-affair' ); ?></p>
		<ul id="tga-section-order-list" class="tga-sortable-sections">
			<?php foreach ( $opts['home_section_order'] as $sec_key ) : ?>
				<?php $enabled = ! empty( $opts['home_section_enabled'][ $sec_key ] ); ?>
				<li class="tga-sortable-item">
					<input type="hidden" name="tga[home_section_order][]" value="<?php echo esc_attr( $sec_key ); ?>" />
					<label>
						<input type="checkbox" name="tga[home_section_enabled][<?php echo esc_attr( $sec_key ); ?>]" value="1" <?php checked( $enabled ); ?> />
						<strong><?php echo esc_html( $section_labels[ $sec_key ] ?? $sec_key ); ?></strong>
					</label>
					<span class="tga-move-btns">
						<button type="button" class="button button-small tga-move-up">&uarr;</button>
						<button type="button" class="button button-small tga-move-down">&darr;</button>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>

		<h2><?php esc_html_e( '1. Cinematic Hero Customization', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><label for="tga_hero_top_label"><?php esc_html_e( 'Top Wordmark Label', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_hero_top_label" name="tga[hero_top_label]" value="<?php echo esc_attr( $opts['hero_top_label'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_hero_eyebrow"><?php esc_html_e( 'Chapter Eyebrow', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_hero_eyebrow" name="tga[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_hero_headline_line1"><?php esc_html_e( 'Headline Line 1', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_hero_headline_line1" name="tga[hero_headline_line1]" value="<?php echo esc_attr( $opts['hero_headline_line1'] ); ?>" class="large-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_hero_headline_line2"><?php esc_html_e( 'Headline Line 2 (Italic)', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" id="tga_hero_headline_line2" name="tga[hero_headline_line2]" value="<?php echo esc_attr( $opts['hero_headline_line2'] ); ?>" class="large-text" /></td>
			</tr>
			<tr>
				<th><label for="tga_hero_description"><?php esc_html_e( 'Hero Subtitle', 'the-grand-affair' ); ?></label></th>
				<td><textarea id="tga_hero_description" name="tga[hero_description]" rows="2" class="large-text"><?php echo esc_textarea( $opts['hero_description'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="tga_hero_media_type"><?php esc_html_e( 'Background Mode', 'the-grand-affair' ); ?></label></th>
				<td>
					<select id="tga_hero_media_type" name="tga[hero_media_type]">
						<option value="video" <?php selected( $opts['hero_media_type'], 'video' ); ?>><?php esc_html_e( 'Cinematic Video Loop (Default)', 'the-grand-affair' ); ?></option>
						<option value="image" <?php selected( $opts['hero_media_type'], 'image' ); ?>><?php esc_html_e( 'High-Resolution Hero Photograph', 'the-grand-affair' ); ?></option>
						<option value="gradient" <?php selected( $opts['hero_media_type'], 'gradient' ); ?>><?php esc_html_e( 'Architectural Espresso Gradient Only', 'the-grand-affair' ); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="tga_hero_video_url"><?php esc_html_e( 'Hero Video MP4 URL', 'the-grand-affair' ); ?></label></th>
				<td>
					<div class="tga-media-row">
						<input type="url" id="tga_hero_video_url" name="tga[hero_video_url]" value="<?php echo esc_url( $opts['hero_video_url'] ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'Leave blank to use bundled theme hero video', 'the-grand-affair' ); ?>" />
						<button type="button" class="button tga-upload-media" data-target="#tga_hero_video_url" data-type="video"><?php esc_html_e( 'Select Video', 'the-grand-affair' ); ?></button>
					</div>
				</td>
			</tr>
			<tr>
				<th><label for="tga_hero_image_url"><?php esc_html_e( 'Custom Hero Background Image (Optional)', 'the-grand-affair' ); ?></label></th>
				<td>
					<div class="tga-media-row">
						<input type="url" id="tga_hero_image_url" name="tga[hero_image_url]" value="<?php echo esc_url( $opts['hero_image_url'] ); ?>" class="large-text" />
						<button type="button" class="button tga-upload-media" data-target="#tga_hero_image_url" data-type="image"><?php esc_html_e( 'Choose Image', 'the-grand-affair' ); ?></button>
					</div>
				</td>
			</tr>
			<tr>
				<th><label for="tga_hero_overlay_opacity"><?php esc_html_e( 'Overlay Darkness (%)', 'the-grand-affair' ); ?></label></th>
				<td><input type="number" id="tga_hero_overlay_opacity" name="tga[hero_overlay_opacity]" value="<?php echo (int) $opts['hero_overlay_opacity']; ?>" min="5" max="90" class="small-text" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Hero Motion Effects', 'the-grand-affair' ); ?></th>
				<td>
					<label><input type="checkbox" name="tga[hero_enable_parallax]" value="1" <?php checked( ! empty( $opts['hero_enable_parallax'] ) ); ?> /> <?php esc_html_e( 'Enable cursor-responsive parallax & scroll fade (respects reduced motion)', 'the-grand-affair' ); ?></label><br />
					<label><input type="checkbox" name="tga[hero_enable_animations]" value="1" <?php checked( ! empty( $opts['hero_enable_animations'] ) ); ?> /> <?php esc_html_e( 'Enable editorial text & veil entrance animations', 'the-grand-affair' ); ?></label>
				</td>
			</tr>
			<tr>
				<th><label for="tga_hero_primary_cta_text"><?php esc_html_e( 'Primary CTA Button & Link', 'the-grand-affair' ); ?></label></th>
				<td>
					<input type="text" id="tga_hero_primary_cta_text" name="tga[hero_primary_cta_text]" value="<?php echo esc_attr( $opts['hero_primary_cta_text'] ); ?>" class="regular-text" />
					<input type="url" name="tga[hero_primary_cta_url]" value="<?php echo esc_url( $opts['hero_primary_cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Blank = Themes page', 'the-grand-affair' ); ?>" />
				</td>
			</tr>
			<tr>
				<th><label for="tga_hero_secondary_cta_text"><?php esc_html_e( 'Secondary CTA Button & Link', 'the-grand-affair' ); ?></label></th>
				<td>
					<input type="text" id="tga_hero_secondary_cta_text" name="tga[hero_secondary_cta_text]" value="<?php echo esc_attr( $opts['hero_secondary_cta_text'] ); ?>" class="regular-text" />
					<input type="url" name="tga[hero_secondary_cta_url]" value="<?php echo esc_url( $opts['hero_secondary_cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Blank = Contact page', 'the-grand-affair' ); ?>" />
				</td>
			</tr>
		</table>

		<h2><?php esc_html_e( '2. About the Atelier Section & Philosophy Pillars', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Atelier Editorial Image', 'the-grand-affair' ); ?></th>
				<td>
					<input type="hidden" id="tga_about_image_id" name="tga[about_image_id]" value="<?php echo (int) $opts['about_image_id']; ?>" />
					<img id="tga_about_image_preview" src="<?php echo esc_url( $about_img_url ); ?>" style="max-height:110px;display:block;margin-bottom:8px;" alt="" />
					<button type="button" class="button tga-upload-media" data-id-target="#tga_about_image_id" data-preview="#tga_about_image_preview" data-type="image"><?php esc_html_e( 'Replace Atelier Photo', 'the-grand-affair' ); ?></button>
				</td>
			</tr>
			<tr><th><label><?php esc_html_e( 'Section Eyebrow', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_eyebrow]" value="<?php echo esc_attr( $opts['about_eyebrow'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Heading & Italic Phrase', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_heading]" value="<?php echo esc_attr( $opts['about_heading'] ); ?>" class="large-text" /><br /><input type="text" name="tga[about_italic_word]" value="<?php echo esc_attr( $opts['about_italic_word'] ); ?>" class="regular-text" placeholder="Word(s) to italicize" style="margin-top:6px;" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Lead Paragraph', 'the-grand-affair' ); ?></label></th><td><textarea name="tga[about_lead]" rows="3" class="large-text"><?php echo esc_textarea( $opts['about_lead'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Supporting Copy', 'the-grand-affair' ); ?></label></th><td><textarea name="tga[about_body]" rows="3" class="large-text"><?php echo esc_textarea( $opts['about_body'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Image Caption', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_caption]" value="<?php echo esc_attr( $opts['about_caption'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'CTA Button Label', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_cta_text]" value="<?php echo esc_attr( $opts['about_cta_text'] ); ?>" class="regular-text" /></td></tr>
		</table>

		<h3><?php esc_html_e( 'Philosophy Pillars', 'the-grand-affair' ); ?></h3>
		<div class="tga-repeater-list">
			<?php foreach ( (array) $opts['philosophy_pillars'] as $idx => $pillar ) : ?>
				<div class="tga-hotspot-row">
					<input type="text" name="tga[pillars][<?php echo (int) $idx; ?>][number]" value="<?php echo esc_attr( $pillar['number'] ?? '' ); ?>" class="small-text" placeholder="01" />
					<input type="text" name="tga[pillars][<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr( $pillar['title'] ?? '' ); ?>" class="regular-text" placeholder="Pillar Title" />
					<textarea name="tga[pillars][<?php echo (int) $idx; ?>][description]" rows="2" class="large-text" style="margin-top:6px;"><?php echo esc_textarea( $pillar['description'] ?? '' ); ?></textarea>
				</div>
			<?php endforeach; ?>
		</div>

		<h2><?php esc_html_e( 'About Page Story, Mission & Vision', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr><th><label><?php esc_html_e( 'Page Banner', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_page_eyebrow]" value="<?php echo esc_attr( $opts['about_page_eyebrow'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Eyebrow', 'the-grand-affair' ); ?>" /><input type="text" name="tga[about_page_heading]" value="<?php echo esc_attr( $opts['about_page_heading'] ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'Heading', 'the-grand-affair' ); ?>" /><p class="description"><?php esc_html_e( 'Wrap a phrase in *asterisks* to italicize it.', 'the-grand-affair' ); ?></p></td></tr>
			<tr><th><label><?php esc_html_e( 'Page Banner Description', 'the-grand-affair' ); ?></label></th><td><textarea name="tga[about_page_description]" rows="2" class="large-text"><?php echo esc_textarea( $opts['about_page_description'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Story Eyebrow & Heading', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_story_eyebrow]" value="<?php echo esc_attr( $opts['about_story_eyebrow'] ); ?>" class="regular-text" /><input type="text" name="tga[about_story_heading]" value="<?php echo esc_attr( $opts['about_story_heading'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Mission', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_mission_heading]" value="<?php echo esc_attr( $opts['about_mission_heading'] ); ?>" class="regular-text" /><textarea name="tga[about_mission]" rows="2" class="large-text"><?php echo esc_textarea( $opts['about_mission'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Vision', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_vision_heading]" value="<?php echo esc_attr( $opts['about_vision_heading'] ); ?>" class="regular-text" /><textarea name="tga[about_vision]" rows="2" class="large-text"><?php echo esc_textarea( $opts['about_vision'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Philosophy Section', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_philosophy_eyebrow]" value="<?php echo esc_attr( $opts['about_philosophy_eyebrow'] ); ?>" class="regular-text" /><input type="text" name="tga[about_philosophy_heading]" value="<?php echo esc_attr( $opts['about_philosophy_heading'] ); ?>" class="large-text" /><textarea name="tga[about_philosophy_description]" rows="2" class="large-text"><?php echo esc_textarea( $opts['about_philosophy_description'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Approach Section', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_approach_eyebrow]" value="<?php echo esc_attr( $opts['about_approach_eyebrow'] ); ?>" class="regular-text" /><input type="text" name="tga[about_approach_heading]" value="<?php echo esc_attr( $opts['about_approach_heading'] ); ?>" class="large-text" /><textarea name="tga[about_approach_description]" rows="2" class="large-text"><?php echo esc_textarea( $opts['about_approach_description'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Closing Callout', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[about_next_step_eyebrow]" value="<?php echo esc_attr( $opts['about_next_step_eyebrow'] ); ?>" class="regular-text" /><input type="text" name="tga[about_next_step_heading]" value="<?php echo esc_attr( $opts['about_next_step_heading'] ); ?>" class="large-text" /><input type="text" name="tga[about_experience_cta_text]" value="<?php echo esc_attr( $opts['about_experience_cta_text'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( '360° link label', 'the-grand-affair' ); ?>" /><input type="text" name="tga[about_contact_cta_text]" value="<?php echo esc_attr( $opts['about_contact_cta_text'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Contact link label', 'the-grand-affair' ); ?>" /></td></tr>
		</table>

		<h3><?php esc_html_e( 'About Page Metrics', 'the-grand-affair' ); ?></h3>
		<div id="tga-about-metrics-list" class="tga-repeater-list">
			<?php foreach ( (array) $opts['about_page_metrics'] as $idx => $metric ) : ?>
				<div class="tga-hotspot-row">
					<button type="button" class="button-link-delete tga-remove-row"><?php esc_html_e( 'Remove Metric', 'the-grand-affair' ); ?></button>
					<input type="text" name="tga[about_metrics][<?php echo (int) $idx; ?>][value]" value="<?php echo esc_attr( $metric['value'] ?? '' ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Metric value', 'the-grand-affair' ); ?>" />
					<input type="text" name="tga[about_metrics][<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr( $metric['label'] ?? '' ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Metric label', 'the-grand-affair' ); ?>" />
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button tga-add-about-metric"><?php esc_html_e( '+ Add Metric', 'the-grand-affair' ); ?></button>

		<h3><?php esc_html_e( 'Planning Approach Steps', 'the-grand-affair' ); ?></h3>
		<div id="tga-about-approach-list" class="tga-repeater-list">
			<?php foreach ( (array) $opts['planning_approach'] as $idx => $step ) : ?>
				<div class="tga-hotspot-row">
					<button type="button" class="button-link-delete tga-remove-row"><?php esc_html_e( 'Remove Step', 'the-grand-affair' ); ?></button>
					<input type="text" name="tga[planning_approach][<?php echo (int) $idx; ?>][phase]" value="<?php echo esc_attr( $step['phase'] ?? '' ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Phase label', 'the-grand-affair' ); ?>" />
					<input type="text" name="tga[planning_approach][<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr( $step['title'] ?? '' ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Step title', 'the-grand-affair' ); ?>" />
					<textarea name="tga[planning_approach][<?php echo (int) $idx; ?>][detail]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Step description', 'the-grand-affair' ); ?>"><?php echo esc_textarea( $step['detail'] ?? '' ); ?></textarea>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button tga-add-about-approach"><?php esc_html_e( '+ Add Approach Step', 'the-grand-affair' ); ?></button>

		<h2><?php esc_html_e( '3. Section Headings (Services, Themes, 360° Studio, Packages)', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<?php
			foreach (
				array(
					'events'   => __( 'Services Section', 'the-grand-affair' ),
					'themes'   => __( 'Themes Section', 'the-grand-affair' ),
					'exp'      => __( '360° Studio Section', 'the-grand-affair' ),
					'packages' => __( 'Packages Section', 'the-grand-affair' ),
					'gallery'  => __( 'Gallery Section', 'the-grand-affair' ),
				) as $prefix => $heading_label
			) :
				?>
				<tr>
					<th><?php echo esc_html( $heading_label ); ?></th>
					<td>
						<input type="text" name="tga[<?php echo esc_attr( $prefix ); ?>_eyebrow]" value="<?php echo esc_attr( $opts[ "{$prefix}_eyebrow" ] ); ?>" class="regular-text" placeholder="Eyebrow" />
						<input type="text" name="tga[<?php echo esc_attr( $prefix ); ?>_heading]" value="<?php echo esc_attr( $opts[ "{$prefix}_heading" ] ); ?>" class="regular-text" placeholder="Heading" />
						<input type="text" name="tga[<?php echo esc_attr( $prefix ); ?>_italic_word]" value="<?php echo esc_attr( $opts[ "{$prefix}_italic_word" ] ); ?>" class="regular-text" placeholder="Italic phrase" />
						<textarea name="tga[<?php echo esc_attr( $prefix ); ?>_description]" rows="2" class="large-text" style="margin-top:6px;"><?php echo esc_textarea( $opts[ "{$prefix}_description" ] ); ?></textarea>
					</td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th><?php esc_html_e( 'Homepage Gallery Link', 'the-grand-affair' ); ?></th>
				<td>
					<input type="text" name="tga[gallery_cta_text]" value="<?php echo esc_attr( $opts['gallery_cta_text'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Button label', 'the-grand-affair' ); ?>" />
					<input type="url" name="tga[gallery_cta_url]" value="<?php echo esc_url( $opts['gallery_cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Optional custom destination', 'the-grand-affair' ); ?>" />
				</td>
			</tr>
		</table>

		<h2><?php esc_html_e( '5. Contact Invitation Section', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr><th><label><?php esc_html_e( 'Eyebrow', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_cta_eyebrow]" value="<?php echo esc_attr( $opts['contact_cta_eyebrow'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Heading', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_cta_heading]" value="<?php echo esc_attr( $opts['contact_cta_heading'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Description', 'the-grand-affair' ); ?></label></th><td><textarea name="tga[contact_cta_description]" rows="2" class="large-text"><?php echo esc_textarea( $opts['contact_cta_description'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Button Label & Destination', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_cta_text]" value="<?php echo esc_attr( $opts['contact_cta_text'] ); ?>" class="regular-text" /> <input type="url" name="tga[contact_cta_url]" value="<?php echo esc_url( $opts['contact_cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Optional custom destination', 'the-grand-affair' ); ?>" /></td></tr>
		</table>

		<h2><?php esc_html_e( '4. Client Testimonials', 'the-grand-affair' ); ?></h2>
		<div id="tga-testimonials-list" class="tga-repeater-list">
			<?php foreach ( (array) $opts['testimonials'] as $idx => $item ) : ?>
				<div class="tga-hotspot-row tga-testimonial-row">
					<div style="display:flex;justify-content:space-between;align-items:center;">
						<strong><?php esc_html_e( 'Testimonial', 'the-grand-affair' ); ?></strong>
						<button type="button" class="button-link-delete tga-remove-row"><?php esc_html_e( 'Remove', 'the-grand-affair' ); ?></button>
					</div>
					<textarea name="tga[testimonials][<?php echo (int) $idx; ?>][quote]" rows="2" class="large-text" placeholder="Client quote..."><?php echo esc_textarea( $item['quote'] ?? '' ); ?></textarea>
					<div style="display:flex;gap:8px;margin-top:6px;">
						<input type="text" name="tga[testimonials][<?php echo (int) $idx; ?>][author]" value="<?php echo esc_attr( $item['author'] ?? '' ); ?>" class="regular-text" placeholder="Client Name" />
						<input type="text" name="tga[testimonials][<?php echo (int) $idx; ?>][event]" value="<?php echo esc_attr( $item['event'] ?? '' ); ?>" class="regular-text" placeholder="Event · Destination" />
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button tga-add-testimonial"><?php esc_html_e( '+ Add Client Testimonial', 'the-grand-affair' ); ?></button>
	</div>
	<?php
}

/**
 * Render Pages Management Hub tab.
 */
function tga_render_tab_pages(): void {
	$pages = get_pages( array( 'sort_column' => 'menu_order' ) );
	?>
	<div class="tga-panel">
		<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
			<h2><?php esc_html_e( 'Website Pages & Dedicated Page Templates', 'the-grand-affair' ); ?></h2>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=page' ) ); ?>"><?php esc_html_e( '+ Create New Page', 'the-grand-affair' ); ?></a>
		</div>
		<p class="description"><?php esc_html_e( 'All existing pages are editable in the WordPress Block Editor (Gutenberg) and support custom Gutenberg patterns under "The Grand Affair".', 'the-grand-affair' ); ?></p>
		<table class="widefat striped" style="margin-top:14px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Page Title', 'the-grand-affair' ); ?></th>
					<th><?php esc_html_e( 'Template Assigned', 'the-grand-affair' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'the-grand-affair' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $pages as $pg ) : ?>
					<?php $tpl = get_post_meta( $pg->ID, '_wp_page_template', true ) ?: 'default'; ?>
					<tr>
						<td><strong><?php echo esc_html( $pg->post_title ); ?></strong></td>
						<td><code><?php echo esc_html( $tpl ); ?></code></td>
						<td>
							<a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $pg->ID ) ); ?>"><?php esc_html_e( 'Edit Page', 'the-grand-affair' ); ?></a>
							<a class="button button-small" href="<?php echo esc_url( get_permalink( $pg->ID ) ); ?>" target="_blank" rel="noreferrer"><?php esc_html_e( 'View', 'the-grand-affair' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Render Contact Details & Social Links tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_contact( array $opts ): void {
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Concierge Contact Information', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr><th><label><?php esc_html_e( 'Primary Office Title', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_primary_title]" value="<?php echo esc_attr( $opts['contact_primary_title'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Primary Address', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_address]" value="<?php echo esc_attr( $opts['contact_address'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Secondary Office Title', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_secondary_title]" value="<?php echo esc_attr( $opts['contact_secondary_title'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Secondary Address', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_secondary_address]" value="<?php echo esc_attr( $opts['contact_secondary_address'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Primary Phone', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_phone]" value="<?php echo esc_attr( $opts['contact_phone'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Secondary Phone', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_secondary_phone]" value="<?php echo esc_attr( $opts['contact_secondary_phone'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Business Email Address', 'the-grand-affair' ); ?></label></th><td><input type="email" name="tga[contact_email]" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Appointment Hours', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[contact_hours]" value="<?php echo esc_attr( $opts['contact_hours'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Instagram URL', 'the-grand-affair' ); ?></label></th><td><input type="url" name="tga[social_instagram]" value="<?php echo esc_url( $opts['social_instagram'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Pinterest URL', 'the-grand-affair' ); ?></label></th><td><input type="url" name="tga[social_pinterest]" value="<?php echo esc_url( $opts['social_pinterest'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'LinkedIn URL', 'the-grand-affair' ); ?></label></th><td><input type="url" name="tga[social_linkedin]" value="<?php echo esc_url( $opts['social_linkedin'] ); ?>" class="large-text" /></td></tr>
		</table>
	</div>
	<?php
}

/**
 * Render Enquiries Form Builder & Email Delivery Settings tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_enquiries( array $opts ): void {
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Enquiry Form Copy & Email Notifications', 'the-grand-affair' ); ?></h2>
		<table class="form-table">
			<tr><th><label><?php esc_html_e( 'Form Eyebrow', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_form_eyebrow]" value="<?php echo esc_attr( $opts['enquiry_form_eyebrow'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Form Heading', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_form_heading]" value="<?php echo esc_attr( $opts['enquiry_form_heading'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Submit Button Label', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_submit_text]" value="<?php echo esc_attr( $opts['enquiry_submit_text'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Confidentiality Note', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_privacy_note]" value="<?php echo esc_attr( $opts['enquiry_privacy_note'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Success Heading ({name})', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_success_heading]" value="<?php echo esc_attr( $opts['enquiry_success_heading'] ); ?>" class="regular-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Success Message', 'the-grand-affair' ); ?></label></th><td><textarea name="tga[enquiry_success_message]" rows="2" class="large-text"><?php echo esc_textarea( $opts['enquiry_success_message'] ); ?></textarea></td></tr>
			<tr><th><label><?php esc_html_e( 'Error Message', 'the-grand-affair' ); ?></label></th><td><input type="text" name="tga[enquiry_error_message]" value="<?php echo esc_attr( $opts['enquiry_error_message'] ); ?>" class="large-text" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Notification Email Recipient', 'the-grand-affair' ); ?></label></th><td><input type="email" name="tga[enquiry_notification_email]" value="<?php echo esc_attr( $opts['enquiry_notification_email'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $opts['contact_email'] ); ?>" /></td></tr>
			<tr><th><label><?php esc_html_e( 'Optional External API Webhook URL (e.g. Django /api/enquiries/)', 'the-grand-affair' ); ?></label></th><td><input type="url" name="tga[enquiry_external_api_url]" value="<?php echo esc_url( $opts['enquiry_external_api_url'] ); ?>" class="large-text" placeholder="Leave blank for native WordPress inbox & wp_mail only" /></td></tr>
		</table>

		<h2><?php esc_html_e( 'Customize Form Fields, Labels & Required Rules', 'the-grand-affair' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Field ID', 'the-grand-affair' ); ?></th>
					<th><?php esc_html_e( 'Custom Field Label', 'the-grand-affair' ); ?></th>
					<th><?php esc_html_e( 'Visible on Form', 'the-grand-affair' ); ?></th>
					<th><?php esc_html_e( 'Required', 'the-grand-affair' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( (array) $opts['enquiry_fields_config'] as $key => $cfg ) : ?>
					<tr>
						<td><code><?php echo esc_html( $key ); ?></code></td>
						<td><input type="text" name="tga[enquiry_fields_config][<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $cfg['label'] ?? '' ); ?>" class="regular-text" /></td>
						<td><input type="checkbox" name="tga[enquiry_fields_config][<?php echo esc_attr( $key ); ?>][enabled]" value="1" <?php checked( ! empty( $cfg['enabled'] ) ); ?> /></td>
						<td><input type="checkbox" name="tga[enquiry_fields_config][<?php echo esc_attr( $key ); ?>][required]" value="1" <?php checked( ! empty( $cfg['required'] ) ); ?> /></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Render Luxury Celebration Concierge Chatbot settings tab.
 *
 * @param array<string, mixed> $opts Theme options.
 */
function tga_render_tab_chatbot( array $opts ): void {
	$has_env_url   = ( defined( 'TGA_N8N_CHAT_URL' ) && '' !== trim( (string) TGA_N8N_CHAT_URL ) ) || '' !== trim( (string) getenv( 'TGA_N8N_CHAT_URL' ) );
	$has_saved_url = ! empty( $opts['chatbot_webhook_url'] );
	$prompts_text  = implode( "\n", array_filter( array_map( 'strval', (array) ( $opts['chatbot_prompts'] ?? array() ) ) ) );
	?>
	<div class="tga-panel">
		<h2><?php esc_html_e( 'Luxury Concierge Chatbot & n8n Integration', 'the-grand-affair' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'Customize the floating concierge window and connect your private n8n Chat Trigger webhook. Webhook URLs are stored strictly server-side and proxied through WordPress AJAX so secrets never appear in public frontend HTML or JavaScript.', 'the-grand-affair' ); ?>
		</p>
		<table class="form-table">
			<tr>
				<th><label><?php esc_html_e( 'Enable Floating Concierge', 'the-grand-affair' ); ?></label></th>
				<td>
					<label>
						<input type="checkbox" name="tga[chatbot_enabled]" value="1" <?php checked( ! empty( $opts['chatbot_enabled'] ) ); ?> />
						<?php esc_html_e( 'Display the Celebration Concierge launcher across storefront pages', 'the-grand-affair' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><label for="tga_chatbot_webhook_url"><?php esc_html_e( 'n8n Chat Webhook URL (Private)', 'the-grand-affair' ); ?></label></th>
				<td>
					<p style="margin-bottom:8px;">
						<strong><?php esc_html_e( 'Connection Status:', 'the-grand-affair' ); ?></strong>
						<?php if ( $has_env_url ) : ?>
							<span style="color:#1b6b3a;font-weight:600;"><?php esc_html_e( 'Active via server constant / environment variable (TGA_N8N_CHAT_URL)', 'the-grand-affair' ); ?></span>
						<?php elseif ( $has_saved_url ) : ?>
							<span style="color:#1b6b3a;font-weight:600;"><?php esc_html_e( 'Active & Stored Securely on Server', 'the-grand-affair' ); ?></span>
						<?php else : ?>
							<span style="color:#8a4b08;font-weight:600;"><?php esc_html_e( 'Not Configured Yet', 'the-grand-affair' ); ?></span>
						<?php endif; ?>
					</p>
					<input
						id="tga_chatbot_webhook_url"
						type="password"
						name="tga[chatbot_webhook_url]"
						value=""
						autocomplete="new-password"
						class="large-text"
						placeholder="<?php echo $has_saved_url ? esc_attr__( 'Saved securely on server — enter a new URL only to replace it', 'the-grand-affair' ) : esc_attr__( 'https://your-n8n-host.example/webhook/your-id/chat', 'the-grand-affair' ); ?>"
					/>
					<?php if ( $has_saved_url ) : ?>
						<p style="margin-top:6px;">
							<label>
								<input type="checkbox" name="tga[chatbot_clear_webhook]" value="1" />
								<?php esc_html_e( 'Remove stored webhook URL', 'the-grand-affair' ); ?>
							</label>
						</p>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Header Wordmark (Optional Override)', 'the-grand-affair' ); ?></label></th>
				<td>
					<input type="text" name="tga[chatbot_wordmark]" value="<?php echo esc_attr( $opts['chatbot_wordmark'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $opts['brand_name'] ); ?>" />
					<p class="description"><?php esc_html_e( 'Leave blank to automatically mirror your Website Business Name.', 'the-grand-affair' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Header Subtitle', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" name="tga[chatbot_subtitle]" value="<?php echo esc_attr( $opts['chatbot_subtitle'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Launcher Hover Tooltip', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" name="tga[chatbot_tooltip]" value="<?php echo esc_attr( $opts['chatbot_tooltip'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Welcome Card Title', 'the-grand-affair' ); ?></label></th>
				<td>
					<input type="text" name="tga[chatbot_welcome_title]" value="<?php echo esc_attr( $opts['chatbot_welcome_title'] ); ?>" class="large-text" />
					<p class="description"><?php esc_html_e( 'Supports optional {brand} placeholder.', 'the-grand-affair' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Welcome Greeting Copy', 'the-grand-affair' ); ?></label></th>
				<td><textarea name="tga[chatbot_welcome_subtitle]" rows="2" class="large-text"><?php echo esc_textarea( $opts['chatbot_welcome_subtitle'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Input Placeholder', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" name="tga[chatbot_input_placeholder]" value="<?php echo esc_attr( $opts['chatbot_input_placeholder'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Suggested Topics Heading', 'the-grand-affair' ); ?></label></th>
				<td><input type="text" name="tga[chatbot_prompts_label]" value="<?php echo esc_attr( $opts['chatbot_prompts_label'] ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label><?php esc_html_e( 'Suggested Prompt Chips (One Per Line)', 'the-grand-affair' ); ?></label></th>
				<td><textarea name="tga[chatbot_prompts_text]" rows="5" class="large-text"><?php echo esc_textarea( $prompts_text ); ?></textarea></td>
			</tr>
		</table>
	</div>
	<?php
}
