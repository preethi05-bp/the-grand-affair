<?php
/**
 * Custom Post Types, Taxonomies, Admin Meta Boxes, and List Columns.
 *
 * Manages client-editable Services, Packages, Gallery items, 360° Themes & Hotspots,
 * and submitted Client Enquiries without third-party dependencies.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all theme Custom Post Types and Taxonomies.
 */
function tga_register_post_types(): void {
	// 1. Services & Celebrations
	register_post_type(
		'tga_service',
		array(
			'labels'          => array(
				'name'               => __( 'Services & Events', 'the-grand-affair' ),
				'singular_name'      => __( 'Service', 'the-grand-affair' ),
				'add_new'            => __( 'Add New Service', 'the-grand-affair' ),
				'add_new_item'       => __( 'Add New Celebration Service', 'the-grand-affair' ),
				'edit_item'          => __( 'Edit Service', 'the-grand-affair' ),
				'all_items'          => __( 'All Services & Events', 'the-grand-affair' ),
			),
			'public'          => true,
			'has_archive'     => false,
			'show_in_rest'    => true,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-awards',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'taxonomies'      => array( 'tga_service_category' ),
			'rewrite'         => array( 'slug' => 'services' ),
		)
	);

	register_taxonomy(
		'tga_service_category',
		array( 'tga_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Service & Event Categories', 'the-grand-affair' ),
				'singular_name' => __( 'Service Category', 'the-grand-affair' ),
				'add_new_item'  => __( 'Add Service Category', 'the-grand-affair' ),
			),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'service-category' ),
		)
	);

	// 2. Planning Packages
	register_post_type(
		'tga_package',
		array(
			'labels'          => array(
				'name'               => __( 'Packages', 'the-grand-affair' ),
				'singular_name'      => __( 'Package', 'the-grand-affair' ),
				'add_new'            => __( 'Add New Package', 'the-grand-affair' ),
				'add_new_item'       => __( 'Add Planning Package', 'the-grand-affair' ),
				'edit_item'          => __( 'Edit Package', 'the-grand-affair' ),
				'all_items'          => __( 'All Packages', 'the-grand-affair' ),
			),
			'public'          => true,
			'has_archive'     => false,
			'show_in_rest'    => true,
			'menu_position'   => 22,
			'menu_icon'       => 'dashicons-portfolio',
			'supports'        => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'         => array( 'slug' => 'planning-packages' ),
		)
	);

	// 3. Gallery Categories & Items
	register_taxonomy(
		'tga_gallery_category',
		array( 'tga_gallery' ),
		array(
			'labels'            => array(
				'name'          => __( 'Gallery Categories', 'the-grand-affair' ),
				'singular_name' => __( 'Category', 'the-grand-affair' ),
				'add_new_item'  => __( 'Add Gallery Category', 'the-grand-affair' ),
			),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'gallery-category' ),
		)
	);

	register_post_type(
		'tga_gallery',
		array(
			'labels'          => array(
				'name'               => __( 'Gallery', 'the-grand-affair' ),
				'singular_name'      => __( 'Gallery Item', 'the-grand-affair' ),
				'add_new'            => __( 'Add Gallery Item', 'the-grand-affair' ),
				'add_new_item'       => __( 'Add Gallery Photo or Video', 'the-grand-affair' ),
				'edit_item'          => __( 'Edit Gallery Item', 'the-grand-affair' ),
				'all_items'          => __( 'All Gallery Items', 'the-grand-affair' ),
			),
			'public'          => true,
			'has_archive'     => false,
			'show_in_rest'    => true,
			'menu_position'   => 23,
			'menu_icon'       => 'dashicons-format-gallery',
			'taxonomies'      => array( 'tga_gallery_category' ),
			'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
			'rewrite'         => array( 'slug' => 'gallery-item' ),
		)
	);

	// 4. 360-Degree Event Themes
	register_post_type(
		'tga_theme',
		array(
			'labels'          => array(
				'name'               => __( '360° Event Themes', 'the-grand-affair' ),
				'singular_name'      => __( '360° Theme', 'the-grand-affair' ),
				'add_new'            => __( 'Add New 360° Theme', 'the-grand-affair' ),
				'add_new_item'       => __( 'Add New 360° Event Theme', 'the-grand-affair' ),
				'edit_item'          => __( 'Edit 360° Event Theme', 'the-grand-affair' ),
				'all_items'          => __( 'All 360° Themes', 'the-grand-affair' ),
			),
			'public'          => true,
			'has_archive'     => false,
			'show_in_rest'    => true,
			'menu_position'   => 24,
			'menu_icon'       => 'dashicons-visibility',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'taxonomies'      => array( 'tga_theme_category' ),
			'rewrite'         => array( 'slug' => 'event-themes' ),
		)
	);

	register_taxonomy(
		'tga_theme_category',
		array( 'tga_theme' ),
		array(
			'labels'            => array(
				'name'          => __( 'Theme Categories', 'the-grand-affair' ),
				'singular_name' => __( 'Theme Category', 'the-grand-affair' ),
				'add_new_item'  => __( 'Add Theme Category', 'the-grand-affair' ),
			),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'theme-category' ),
		)
	);
	foreach (
		array(
			'palatial-heritage'       => __( 'Palatial & Heritage', 'the-grand-affair' ),
			'botanical-coastal'       => __( 'Botanical & Coastal', 'the-grand-affair' ),
			'contemporary-ethereal'   => __( 'Contemporary & Ethereal', 'the-grand-affair' ),
		) as $slug => $name
	) {
		if ( ! term_exists( $slug, 'tga_theme_category' ) ) {
			wp_insert_term( $name, 'tga_theme_category', array( 'slug' => $slug ) );
		}
	}

	// 5. Client Enquiries Inbox
	register_post_type(
		'tga_enquiry',
		array(
			'labels'          => array(
				'name'               => __( 'Enquiries', 'the-grand-affair' ),
				'singular_name'      => __( 'Enquiry', 'the-grand-affair' ),
				'edit_item'          => __( 'View & Manage Enquiry', 'the-grand-affair' ),
				'all_items'          => __( 'All Enquiries', 'the-grand-affair' ),
				'search_items'       => __( 'Search Enquiries', 'the-grand-affair' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_position'   => 25,
			'menu_icon'       => 'dashicons-email-alt',
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'tga_register_post_types' );

/**
 * Register custom meta boxes across CPTs cleanly.
 */
function tga_add_meta_boxes(): void {
	add_meta_box(
		'tga_service_meta',
		__( 'Service & Portfolio Details', 'the-grand-affair' ),
		'tga_render_service_meta_box',
		'tga_service',
		'normal',
		'high'
	);

	add_meta_box(
		'tga_package_meta',
		__( 'Planning Tier Configuration', 'the-grand-affair' ),
		'tga_render_package_meta_box',
		'tga_package',
		'normal',
		'high'
	);

	add_meta_box(
		'tga_gallery_meta',
		__( 'Gallery Media & Settings', 'the-grand-affair' ),
		'tga_render_gallery_meta_box',
		'tga_gallery',
		'normal',
		'high'
	);

	add_meta_box(
		'tga_theme_details_meta',
		__( 'Theme Identity, Palette & Visibility', 'the-grand-affair' ),
		'tga_render_theme_details_meta_box',
		'tga_theme',
		'normal',
		'high'
	);

	add_meta_box(
		'tga_theme_360_meta',
		__( '360° Panorama Asset & Interactive Hotspots', 'the-grand-affair' ),
		'tga_render_theme_360_meta_box',
		'tga_theme',
		'normal',
		'high'
	);

	add_meta_box(
		'tga_enquiry_dossier_meta',
		__( 'Submitted Celebration Dossier', 'the-grand-affair' ),
		'tga_render_enquiry_meta_box',
		'tga_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tga_add_meta_boxes' );

/**
 * Render Service meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_service_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'tga_save_service_meta', 'tga_service_nonce' );
	$number     = get_post_meta( $post->ID, '_tga_service_number', true ) ?: '01';
	$subtitle   = get_post_meta( $post->ID, '_tga_service_subtitle', true );
	$price      = get_post_meta( $post->ID, '_tga_service_price', true );
	$highlights = get_post_meta( $post->ID, '_tga_service_highlights', true );
	$gallery_ids = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, '_tga_service_gallery_ids', true ) ) );
	$enabled    = get_post_meta( $post->ID, '_tga_service_enabled', true );
	$is_enabled = '' === $enabled || '1' === $enabled;
	?>
	<div class="tga-meta-grid">
		<p class="tga-meta-field">
			<label for="tga_service_number"><?php esc_html_e( 'Display Number (e.g. 01)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_service_number" name="tga_service_number" value="<?php echo esc_attr( $number ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_service_price"><?php esc_html_e( 'Starting Price / Guest Scale (e.g. From $15,000 or 60 - 450 Guests)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_service_price" name="tga_service_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_service_subtitle"><?php esc_html_e( 'Editorial Subtitle', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_service_subtitle" name="tga_service_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="large-text" />
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_service_highlights"><?php esc_html_e( 'Included Highlights (One per line)', 'the-grand-affair' ); ?></label>
			<textarea id="tga_service_highlights" name="tga_service_highlights" rows="4" class="large-text"><?php echo esc_textarea( $highlights ); ?></textarea>
		</p>
		<div class="tga-meta-field tga-meta-field--full">
			<label for="tga_service_gallery_ids"><?php esc_html_e( 'Service Gallery Images', 'the-grand-affair' ); ?></label>
			<input type="hidden" id="tga_service_gallery_ids" name="tga_service_gallery_ids" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>" />
			<div id="tga_service_gallery_preview" class="tga-media-gallery-preview">
				<?php foreach ( $gallery_ids as $gallery_id ) : ?>
					<?php echo wp_get_attachment_image( $gallery_id, 'thumbnail', false, array( 'alt' => '' ) ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button tga-upload-media" data-id-target="#tga_service_gallery_ids" data-preview="#tga_service_gallery_preview" data-multiple="true" data-type="image"><?php esc_html_e( 'Choose Gallery Images', 'the-grand-affair' ); ?></button>
			<button type="button" class="button-link-delete tga-clear-media" data-id-target="#tga_service_gallery_ids" data-preview="#tga_service_gallery_preview"><?php esc_html_e( 'Remove All Gallery Images', 'the-grand-affair' ); ?></button>
		</div>
		<p class="tga-meta-field tga-meta-field--full">
			<label>
				<input type="checkbox" name="tga_service_enabled" value="1" <?php checked( $is_enabled ); ?> />
				<?php esc_html_e( 'Enable and display this service on the website (use Page Attributes → Order to change sort order).', 'the-grand-affair' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Render Package meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_package_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'tga_save_package_meta', 'tga_package_nonce' );
	$tier       = get_post_meta( $post->ID, '_tga_pkg_tier', true ) ?: 'Tier I';
	$subtitle   = get_post_meta( $post->ID, '_tga_pkg_subtitle', true );
	$price      = get_post_meta( $post->ID, '_tga_pkg_price', true );
	$ideal      = get_post_meta( $post->ID, '_tga_pkg_ideal', true );
	$inclusions = get_post_meta( $post->ID, '_tga_pkg_inclusions', true );
	$featured   = '1' === get_post_meta( $post->ID, '_tga_pkg_featured', true );
	$enabled    = get_post_meta( $post->ID, '_tga_pkg_enabled', true );
	$cta_text   = get_post_meta( $post->ID, '_tga_pkg_cta_text', true );
	$cta_url    = get_post_meta( $post->ID, '_tga_pkg_cta_url', true );
	$is_enabled = '' === $enabled || '1' === $enabled;
	?>
	<div class="tga-meta-grid">
		<p class="tga-meta-field">
			<label for="tga_pkg_tier"><?php esc_html_e( 'Tier Label (e.g. Tier I)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_pkg_tier" name="tga_pkg_tier" value="<?php echo esc_attr( $tier ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_pkg_price"><?php esc_html_e( 'Starting Price / Investment', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_pkg_price" name="tga_pkg_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_pkg_subtitle"><?php esc_html_e( 'Package Subtitle', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_pkg_subtitle" name="tga_pkg_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_pkg_ideal"><?php esc_html_e( 'Ideal For', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_pkg_ideal" name="tga_pkg_ideal" value="<?php echo esc_attr( $ideal ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_pkg_inclusions"><?php esc_html_e( 'Deliverables / Inclusions (One per line)', 'the-grand-affair' ); ?></label>
			<textarea id="tga_pkg_inclusions" name="tga_pkg_inclusions" rows="6" class="large-text"><?php echo esc_textarea( $inclusions ); ?></textarea>
		</p>
		<p class="tga-meta-field">
			<label for="tga_pkg_cta_text"><?php esc_html_e( 'Enquiry Button Label', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_pkg_cta_text" name="tga_pkg_cta_text" value="<?php echo esc_attr( $cta_text ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Leave blank to use the default label', 'the-grand-affair' ); ?>" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_pkg_cta_url"><?php esc_html_e( 'Enquiry Button Destination', 'the-grand-affair' ); ?></label>
			<input type="url" id="tga_pkg_cta_url" name="tga_pkg_cta_url" value="<?php echo esc_url( $cta_url ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Leave blank to use the Contact page', 'the-grand-affair' ); ?>" />
		</p>
		<p class="tga-meta-field">
			<label><input type="checkbox" name="tga_pkg_featured" value="1" <?php checked( $featured ); ?> /> <?php esc_html_e( 'Highlight as Signature Choice / Featured Tier', 'the-grand-affair' ); ?></label>
		</p>
		<p class="tga-meta-field">
			<label><input type="checkbox" name="tga_pkg_enabled" value="1" <?php checked( $is_enabled ); ?> /> <?php esc_html_e( 'Show package on website', 'the-grand-affair' ); ?></label>
		</p>
	</div>
	<?php
}

/**
 * Render Gallery item meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_gallery_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'tga_save_gallery_meta', 'tga_gallery_nonce' );
	$media_type = get_post_meta( $post->ID, '_tga_gallery_media_type', true ) ?: 'image';
	$video_url  = get_post_meta( $post->ID, '_tga_gallery_video_url', true );
	$caption    = get_post_meta( $post->ID, '_tga_gallery_caption', true );
	$featured   = '1' === get_post_meta( $post->ID, '_tga_gallery_featured', true );
	?>
	<div class="tga-meta-grid">
		<p class="tga-meta-field">
			<label for="tga_gallery_media_type"><?php esc_html_e( 'Media Type', 'the-grand-affair' ); ?></label>
			<select id="tga_gallery_media_type" name="tga_gallery_media_type">
				<option value="image" <?php selected( $media_type, 'image' ); ?>><?php esc_html_e( 'Featured Image (set on right panel)', 'the-grand-affair' ); ?></option>
				<option value="video" <?php selected( $media_type, 'video' ); ?>><?php esc_html_e( 'Video (MP4 from Media Library)', 'the-grand-affair' ); ?></option>
			</select>
		</p>
		<p class="tga-meta-field">
			<label><input type="checkbox" name="tga_gallery_featured" value="1" <?php checked( $featured ); ?> /> <?php esc_html_e( 'Mark as Featured Gallery Highlight', 'the-grand-affair' ); ?></label>
		</p>
		<div class="tga-meta-field tga-meta-field--full">
			<label for="tga_gallery_video_url"><?php esc_html_e( 'Self-Hosted MP4 Video URL (when Video type is selected)', 'the-grand-affair' ); ?></label>
			<div class="tga-media-row">
				<input type="url" id="tga_gallery_video_url" name="tga_gallery_video_url" value="<?php echo esc_url( $video_url ); ?>" class="large-text tga-media-url" />
				<button type="button" class="button tga-upload-media" data-target="#tga_gallery_video_url" data-type="video"><?php esc_html_e( 'Choose Video', 'the-grand-affair' ); ?></button>
			</div>
		</div>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_gallery_caption"><?php esc_html_e( 'Editorial Caption & Location', 'the-grand-affair' ); ?></label>
			<textarea id="tga_gallery_caption" name="tga_gallery_caption" rows="3" class="large-text"><?php echo esc_textarea( $caption ); ?></textarea>
		</p>
	</div>
	<?php
}

/**
 * Render 360° Theme details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_theme_details_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'tga_save_theme_meta', 'tga_theme_nonce' );
	$cat_group  = get_post_meta( $post->ID, '_tga_theme_category_group', true ) ?: 'palatial-heritage';
	$venue_name = get_post_meta( $post->ID, '_tga_theme_venue_name', true );
	$mood       = get_post_meta( $post->ID, '_tga_theme_mood', true );
	$venue_fit  = get_post_meta( $post->ID, '_tga_theme_venue_fit', true );
	$p_names    = get_post_meta( $post->ID, '_tga_theme_palette_names', true );
	$p1         = get_post_meta( $post->ID, '_tga_theme_color_1', true ) ?: '#FAF7F2';
	$p2         = get_post_meta( $post->ID, '_tga_theme_color_2', true ) ?: '#4A1822';
	$p3         = get_post_meta( $post->ID, '_tga_theme_color_3', true ) ?: '#A68446';
	$exp_desc   = get_post_meta( $post->ID, '_tga_theme_experience_desc', true );
	$details    = get_post_meta( $post->ID, '_tga_theme_details', true );
	$enabled    = get_post_meta( $post->ID, '_tga_theme_enabled', true );
	$is_enabled = '' === $enabled || '1' === $enabled;
	$featured   = '1' === get_post_meta( $post->ID, '_tga_theme_featured', true );
	?>
	<div class="tga-meta-grid">
		<p class="tga-meta-field">
			<label for="tga_theme_category_group"><?php esc_html_e( 'Filter Collection Category', 'the-grand-affair' ); ?></label>
			<select id="tga_theme_category_group" name="tga_theme_category_group">
				<option value="palatial-heritage" <?php selected( $cat_group, 'palatial-heritage' ); ?>><?php esc_html_e( 'Palatial & Heritage', 'the-grand-affair' ); ?></option>
				<option value="botanical-coastal" <?php selected( $cat_group, 'botanical-coastal' ); ?>><?php esc_html_e( 'Botanical & Coastal', 'the-grand-affair' ); ?></option>
				<option value="contemporary-ethereal" <?php selected( $cat_group, 'contemporary-ethereal' ); ?>><?php esc_html_e( 'Contemporary & Ethereal', 'the-grand-affair' ); ?></option>
			</select>
		</p>
		<p class="tga-meta-field">
			<label for="tga_theme_venue_name"><?php esc_html_e( '360° Environment Title (e.g. Grand Galerie Ballroom)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_theme_venue_name" name="tga_theme_venue_name" value="<?php echo esc_attr( $venue_name ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_theme_mood"><?php esc_html_e( 'Mood Tags (e.g. Palatial, Candlelit, Regal)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_theme_mood" name="tga_theme_mood" value="<?php echo esc_attr( $mood ); ?>" class="regular-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_theme_venue_fit"><?php esc_html_e( 'Ideal Venue Fit', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_theme_venue_fit" name="tga_theme_venue_fit" value="<?php echo esc_attr( $venue_fit ); ?>" class="regular-text" />
		</p>
		<div class="tga-meta-field tga-meta-field--full">
			<label><?php esc_html_e( 'Color Palette Swatches', 'the-grand-affair' ); ?></label>
			<div class="tga-swatch-inputs">
				<input type="text" name="tga_theme_color_1" value="<?php echo esc_attr( $p1 ); ?>" class="tga-color-picker" data-default-color="#FAF7F2" />
				<input type="text" name="tga_theme_color_2" value="<?php echo esc_attr( $p2 ); ?>" class="tga-color-picker" data-default-color="#4A1822" />
				<input type="text" name="tga_theme_color_3" value="<?php echo esc_attr( $p3 ); ?>" class="tga-color-picker" data-default-color="#A68446" />
			</div>
		</div>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_theme_palette_names"><?php esc_html_e( 'Palette Caption (e.g. Ivory · Deep Burgundy · Antique Gold)', 'the-grand-affair' ); ?></label>
			<input type="text" id="tga_theme_palette_names" name="tga_theme_palette_names" value="<?php echo esc_attr( $p_names ); ?>" class="large-text" />
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_theme_experience_desc"><?php esc_html_e( '360° Studio Design Direction Summary', 'the-grand-affair' ); ?></label>
			<textarea id="tga_theme_experience_desc" name="tga_theme_experience_desc" rows="2" class="large-text"><?php echo esc_textarea( $exp_desc ); ?></textarea>
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label for="tga_theme_details"><?php esc_html_e( 'Signature Theme Details (One per line)', 'the-grand-affair' ); ?></label>
			<textarea id="tga_theme_details" name="tga_theme_details" rows="4" class="large-text"><?php echo esc_textarea( $details ); ?></textarea>
		</p>
		<p class="tga-meta-field tga-meta-field--full">
			<label><input type="checkbox" name="tga_theme_enabled" value="1" <?php checked( $is_enabled ); ?> /> <?php esc_html_e( 'Enable this theme in Galleries and the 360° Event Experience', 'the-grand-affair' ); ?></label>
		</p>
		<p class="tga-meta-field">
			<label><input type="checkbox" name="tga_theme_featured" value="1" <?php checked( $featured ); ?> /> <?php esc_html_e( 'Feature this theme on the homepage', 'the-grand-affair' ); ?></label>
		</p>
	</div>
	<?php
}

/**
 * Render 360° Panorama Upload & Interactive Hotspots Repeater meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_theme_360_meta_box( WP_Post $post ): void {
	$pano_id    = (int) get_post_meta( $post->ID, '_tga_theme_panorama_id', true );
	$pano_url   = get_post_meta( $post->ID, '_tga_theme_panorama_url', true );
	if ( $pano_id ) {
		$resolved = wp_get_attachment_url( $pano_id );
		if ( $resolved ) {
			$pano_url = $resolved;
		}
	}
	$yaw        = get_post_meta( $post->ID, '_tga_theme_initial_yaw', true );
	$yaw        = '' === $yaw ? '180' : $yaw;
	$pitch      = get_post_meta( $post->ID, '_tga_theme_initial_pitch', true );
	$pitch      = '' === $pitch ? '2' : $pitch;
	$hotspots   = get_post_meta( $post->ID, '_tga_theme_hotspots', true );
	if ( ! is_array( $hotspots ) ) {
		$hotspots = array();
	}
	?>
	<div class="tga-meta-grid">
		<div class="tga-meta-field tga-meta-field--full">
			<label for="tga_theme_panorama_url"><?php esc_html_e( 'Equirectangular 360° Panorama Image (Recommended: 4096×2048 2:1 JPEG)', 'the-grand-affair' ); ?></label>
			<div class="tga-media-row">
				<input type="hidden" id="tga_theme_panorama_id" name="tga_theme_panorama_id" value="<?php echo esc_attr( $pano_id ); ?>" />
				<input type="url" id="tga_theme_panorama_url" name="tga_theme_panorama_url" value="<?php echo esc_url( $pano_url ); ?>" class="large-text tga-media-url" />
				<button type="button" class="button button-primary tga-upload-media" data-target="#tga_theme_panorama_url" data-id-target="#tga_theme_panorama_id" data-preview="#tga_panorama_picker_preview" data-type="image"><?php esc_html_e( 'Upload / Select 360° Image', 'the-grand-affair' ); ?></button>
			</div>
			<p class="description"><?php esc_html_e( 'Upload your equirectangular venue panorama from the WordPress Media Library. Remember also to set a standard Card Thumbnail via Featured Image on the right.', 'the-grand-affair' ); ?></p>
		</div>

		<p class="tga-meta-field">
			<label for="tga_theme_initial_yaw"><?php esc_html_e( 'Initial Camera Yaw (0–360°)', 'the-grand-affair' ); ?></label>
			<input type="number" min="0" max="360" id="tga_theme_initial_yaw" name="tga_theme_initial_yaw" value="<?php echo esc_attr( $yaw ); ?>" class="small-text" />
		</p>
		<p class="tga-meta-field">
			<label for="tga_theme_initial_pitch"><?php esc_html_e( 'Initial Camera Pitch (-85° to +85°)', 'the-grand-affair' ); ?></label>
			<input type="number" min="-85" max="85" id="tga_theme_initial_pitch" name="tga_theme_initial_pitch" value="<?php echo esc_attr( $pitch ); ?>" class="small-text" />
		</p>

		<div class="tga-meta-field tga-meta-field--full">
			<h4><?php esc_html_e( 'Interactive Hotspot Visual Coordinate Helper', 'the-grand-affair' ); ?></h4>
			<p class="description"><?php esc_html_e( 'Select any hotspot row below, then click directly on the panoramic preview to position its exact horizontal (U) and vertical (V) coordinates.', 'the-grand-affair' ); ?></p>
			<div class="tga-pano-picker-wrap">
				<img id="tga_panorama_picker_preview" src="<?php echo esc_url( $pano_url ); ?>" alt="" style="<?php echo $pano_url ? '' : 'display:none;'; ?>" />
				<div class="tga-pano-picker-dot" id="tga_pano_picker_dot" style="display:none;"></div>
			</div>
		</div>

		<div class="tga-meta-field tga-meta-field--full">
			<h4><?php esc_html_e( '360° Spatial Hotspots', 'the-grand-affair' ); ?></h4>
			<div id="tga-hotspots-list" class="tga-repeater-list">
				<?php foreach ( $hotspots as $idx => $hs ) : ?>
					<?php tga_render_hotspot_row( $idx, $hs ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button tga-add-hotspot"><?php esc_html_e( '+ Add 360° Hotspot Marker', 'the-grand-affair' ); ?></button>
		</div>
	</div>
	<?php
}

/**
 * Helper rendering a single hotspot row in the 360° Theme meta box.
 *
 * @param int|string           $idx Row index.
 * @param array<string, mixed> $hs  Hotspot data.
 */
function tga_render_hotspot_row( $idx, array $hs ): void {
	$types = array( 'Stage', 'Entrance', 'Seating', 'Lighting', 'Dining', 'Decorations' );
	$type  = $hs['type'] ?? 'Stage';
	$label = $hs['label'] ?? '';
	$u     = isset( $hs['u'] ) ? (string) $hs['u'] : '0.5';
	$v     = isset( $hs['v'] ) ? (string) $hs['v'] : '0.5';
	$desc  = $hs['summary'] ?? '';
	?>
	<div class="tga-hotspot-row" data-index="<?php echo esc_attr( $idx ); ?>">
		<div class="tga-hotspot-row__head">
			<label class="tga-hotspot-active-toggle">
				<input type="radio" name="tga_active_hotspot_picker" value="<?php echo esc_attr( $idx ); ?>" />
				<span><?php esc_html_e( 'Target for Visual Coordinate Click', 'the-grand-affair' ); ?></span>
			</label>
			<button type="button" class="button-link-delete tga-remove-row"><?php esc_html_e( 'Remove Marker', 'the-grand-affair' ); ?></button>
		</div>
		<div class="tga-hotspot-row__fields">
			<select name="tga_hotspots[<?php echo esc_attr( $idx ); ?>][type]">
				<?php foreach ( $types as $option ) : ?>
					<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $type, $option ); ?>><?php echo esc_html( $option ); ?></option>
				<?php endforeach; ?>
			</select>
			<input type="text" name="tga_hotspots[<?php echo esc_attr( $idx ); ?>][label]" value="<?php echo esc_attr( $label ); ?>" placeholder="<?php esc_attr_e( 'Hotspot Label (e.g. Grand Gallery Stage)', 'the-grand-affair' ); ?>" />
			<input type="number" step="0.01" min="0" max="1" class="tga-uv-u" name="tga_hotspots[<?php echo esc_attr( $idx ); ?>][u]" value="<?php echo esc_attr( $u ); ?>" title="Horizontal U (0..1)" />
			<input type="number" step="0.01" min="0" max="1" class="tga-uv-v" name="tga_hotspots[<?php echo esc_attr( $idx ); ?>][v]" value="<?php echo esc_attr( $v ); ?>" title="Vertical V (0..1)" />
		</div>
		<textarea name="tga_hotspots[<?php echo esc_attr( $idx ); ?>][summary]" rows="2" placeholder="<?php esc_attr_e( 'Describe the decor, lighting, or architectural feature at this marker...', 'the-grand-affair' ); ?>"><?php echo esc_textarea( $desc ); ?></textarea>
	</div>
	<?php
}

/**
 * Render Client Enquiry detail & status management meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tga_render_enquiry_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'tga_save_enquiry_meta', 'tga_enquiry_nonce' );
	$ref          = get_post_meta( $post->ID, '_tga_enq_reference', true );
	$email        = get_post_meta( $post->ID, '_tga_enq_email', true );
	$phone        = get_post_meta( $post->ID, '_tga_enq_phone', true );
	$event_type   = get_post_meta( $post->ID, '_tga_enq_event_type', true );
	$package      = get_post_meta( $post->ID, '_tga_enq_package', true );
	$theme        = get_post_meta( $post->ID, '_tga_enq_theme', true );
	$flower_color = get_post_meta( $post->ID, '_tga_enq_flower_color', true );
	$lighting     = get_post_meta( $post->ID, '_tga_enq_lighting', true );
	$decor        = get_post_meta( $post->ID, '_tga_enq_decor', true );
	$event_date   = get_post_meta( $post->ID, '_tga_enq_event_date', true );
	$location     = get_post_meta( $post->ID, '_tga_enq_location', true );
	$guests       = get_post_meta( $post->ID, '_tga_enq_guest_count', true );
	$budget       = get_post_meta( $post->ID, '_tga_enq_budget', true );
	$vision       = get_post_meta( $post->ID, '_tga_enq_vision', true );
	$status       = get_post_meta( $post->ID, '_tga_enq_status', true ) ?: 'new';
	$notes        = get_post_meta( $post->ID, '_tga_enq_admin_notes', true );
	$statuses     = array(
		'new'                    => __( 'New Dossier', 'the-grand-affair' ),
		'in_review'              => __( 'In Review', 'the-grand-affair' ),
		'consultation_scheduled' => __( 'Consultation Scheduled', 'the-grand-affair' ),
		'quoted'                 => __( 'Quoted', 'the-grand-affair' ),
		'archived'               => __( 'Archived', 'the-grand-affair' ),
	);
	?>
	<table class="form-table tga-enquiry-table">
		<tr><th><?php esc_html_e( 'Reference Code', 'the-grand-affair' ); ?></th><td><code><?php echo esc_html( $ref ); ?></code></td></tr>
		<tr><th><?php esc_html_e( 'Client Email', 'the-grand-affair' ); ?></th><td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td></tr>
		<tr><th><?php esc_html_e( 'Telephone', 'the-grand-affair' ); ?></th><td><?php echo esc_html( $phone ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Celebration Type', 'the-grand-affair' ); ?></th><td><?php echo esc_html( $event_type ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Package / Tier', 'the-grand-affair' ); ?></th><td><?php echo esc_html( $package ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Theme Direction', 'the-grand-affair' ); ?></th><td><?php echo esc_html( $theme ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( '360° Brief Selections', 'the-grand-affair' ); ?></th><td><?php echo esc_html( trim( implode( ' · ', array_filter( array( $flower_color, $lighting, $decor ) ) ) ) ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Target Date & Venue', 'the-grand-affair' ); ?></th><td><?php echo esc_html( trim( $event_date . ( $location ? ' — ' . $location : '' ) ) ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Guest Count / Budget', 'the-grand-affair' ); ?></th><td><?php echo esc_html( trim( $guests . ( $budget ? ' · ' . $budget : '' ) ) ?: '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Vision & Requirements', 'the-grand-affair' ); ?></th><td><div class="tga-enquiry-vision"><?php echo wp_kses_post( wpautop( esc_html( $vision ) ) ); ?></div></td></tr>
		<tr>
			<th><label for="tga_enq_status"><?php esc_html_e( 'Enquiry Status', 'the-grand-affair' ); ?></label></th>
			<td>
				<select id="tga_enq_status" name="tga_enq_status">
					<?php foreach ( $statuses as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="tga_enq_admin_notes"><?php esc_html_e( 'Private Director Notes', 'the-grand-affair' ); ?></label></th>
			<td><textarea id="tga_enq_admin_notes" name="tga_enq_admin_notes" rows="4" class="large-text"><?php echo esc_textarea( $notes ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * Persist custom post type metadata securely with nonce & capability verification.
 *
 * @param int $post_id Post ID being saved.
 */
function tga_save_post_meta( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'tga_service' === $post_type && isset( $_POST['tga_service_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tga_service_nonce'] ) ), 'tga_save_service_meta' ) ) {
		update_post_meta( $post_id, '_tga_service_number', sanitize_text_field( wp_unslash( $_POST['tga_service_number'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_service_subtitle', sanitize_text_field( wp_unslash( $_POST['tga_service_subtitle'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_service_price', sanitize_text_field( wp_unslash( $_POST['tga_service_price'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_service_highlights', sanitize_textarea_field( wp_unslash( $_POST['tga_service_highlights'] ?? '' ) ) );
		$gallery_ids = array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['tga_service_gallery_ids'] ?? '' ) ) ) ) );
		update_post_meta( $post_id, '_tga_service_gallery_ids', array_values( array_unique( $gallery_ids ) ) );
		update_post_meta( $post_id, '_tga_service_enabled', isset( $_POST['tga_service_enabled'] ) ? '1' : '0' );
	}

	if ( 'tga_package' === $post_type && isset( $_POST['tga_package_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tga_package_nonce'] ) ), 'tga_save_package_meta' ) ) {
		update_post_meta( $post_id, '_tga_pkg_tier', sanitize_text_field( wp_unslash( $_POST['tga_pkg_tier'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_subtitle', sanitize_text_field( wp_unslash( $_POST['tga_pkg_subtitle'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_price', sanitize_text_field( wp_unslash( $_POST['tga_pkg_price'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_ideal', sanitize_text_field( wp_unslash( $_POST['tga_pkg_ideal'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_inclusions', sanitize_textarea_field( wp_unslash( $_POST['tga_pkg_inclusions'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_cta_text', sanitize_text_field( wp_unslash( $_POST['tga_pkg_cta_text'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_cta_url', esc_url_raw( wp_unslash( $_POST['tga_pkg_cta_url'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_pkg_featured', isset( $_POST['tga_pkg_featured'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_tga_pkg_enabled', isset( $_POST['tga_pkg_enabled'] ) ? '1' : '0' );
	}

	if ( 'tga_gallery' === $post_type && isset( $_POST['tga_gallery_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tga_gallery_nonce'] ) ), 'tga_save_gallery_meta' ) ) {
		$media_type = sanitize_text_field( wp_unslash( $_POST['tga_gallery_media_type'] ?? 'image' ) );
		update_post_meta( $post_id, '_tga_gallery_media_type', in_array( $media_type, array( 'image', 'video' ), true ) ? $media_type : 'image' );
		update_post_meta( $post_id, '_tga_gallery_video_url', esc_url_raw( wp_unslash( $_POST['tga_gallery_video_url'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_gallery_caption', sanitize_textarea_field( wp_unslash( $_POST['tga_gallery_caption'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_gallery_featured', isset( $_POST['tga_gallery_featured'] ) ? '1' : '0' );
	}

	if ( 'tga_theme' === $post_type && isset( $_POST['tga_theme_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tga_theme_nonce'] ) ), 'tga_save_theme_meta' ) ) {
		update_post_meta( $post_id, '_tga_theme_category_group', sanitize_key( wp_unslash( $_POST['tga_theme_category_group'] ?? 'palatial-heritage' ) ) );
		update_post_meta( $post_id, '_tga_theme_venue_name', sanitize_text_field( wp_unslash( $_POST['tga_theme_venue_name'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_mood', sanitize_text_field( wp_unslash( $_POST['tga_theme_mood'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_venue_fit', sanitize_text_field( wp_unslash( $_POST['tga_theme_venue_fit'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_palette_names', sanitize_text_field( wp_unslash( $_POST['tga_theme_palette_names'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_color_1', sanitize_hex_color( wp_unslash( $_POST['tga_theme_color_1'] ?? '' ) ) ?: '#FAF7F2' );
		update_post_meta( $post_id, '_tga_theme_color_2', sanitize_hex_color( wp_unslash( $_POST['tga_theme_color_2'] ?? '' ) ) ?: '#4A1822' );
		update_post_meta( $post_id, '_tga_theme_color_3', sanitize_hex_color( wp_unslash( $_POST['tga_theme_color_3'] ?? '' ) ) ?: '#A68446' );
		update_post_meta( $post_id, '_tga_theme_experience_desc', sanitize_textarea_field( wp_unslash( $_POST['tga_theme_experience_desc'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_details', sanitize_textarea_field( wp_unslash( $_POST['tga_theme_details'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_enabled', isset( $_POST['tga_theme_enabled'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_tga_theme_featured', isset( $_POST['tga_theme_featured'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_tga_theme_panorama_id', absint( $_POST['tga_theme_panorama_id'] ?? 0 ) );
		update_post_meta( $post_id, '_tga_theme_panorama_url', esc_url_raw( wp_unslash( $_POST['tga_theme_panorama_url'] ?? '' ) ) );
		update_post_meta( $post_id, '_tga_theme_initial_yaw', max( 0, min( 360, (int) ( $_POST['tga_theme_initial_yaw'] ?? 180 ) ) ) );
		update_post_meta( $post_id, '_tga_theme_initial_pitch', max( -85, min( 85, (int) ( $_POST['tga_theme_initial_pitch'] ?? 2 ) ) ) );

		$raw_hotspots  = isset( $_POST['tga_hotspots'] ) && is_array( $_POST['tga_hotspots'] ) ? wp_unslash( $_POST['tga_hotspots'] ) : array();
		$clean_markers = array();
		$allowed_types = array( 'Stage', 'Entrance', 'Seating', 'Lighting', 'Dining', 'Decorations' );
		$counter       = 1;
		foreach ( $raw_hotspots as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$label = sanitize_text_field( $item['label'] ?? '' );
			if ( '' === $label ) {
				continue;
			}
			$type            = in_array( $item['type'] ?? '', $allowed_types, true ) ? $item['type'] : 'Stage';
			$u               = max( 0.0, min( 1.0, (float) ( $item['u'] ?? 0.5 ) ) );
			$v               = max( 0.0, min( 1.0, (float) ( $item['v'] ?? 0.5 ) ) );
			$summary         = sanitize_textarea_field( $item['summary'] ?? '' );
			$clean_markers[] = tga_build_hotspot( 'hs-' . $post_id . '-' . $counter, $type, $label, $u, $v, $summary );
			++$counter;
		}
		update_post_meta( $post_id, '_tga_theme_hotspots', $clean_markers );
	}

	if ( 'tga_enquiry' === $post_type && isset( $_POST['tga_enquiry_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tga_enquiry_nonce'] ) ), 'tga_save_enquiry_meta' ) ) {
		$allowed_statuses = array( 'new', 'in_review', 'consultation_scheduled', 'quoted', 'archived' );
		$status           = sanitize_key( wp_unslash( $_POST['tga_enq_status'] ?? 'new' ) );
		update_post_meta( $post_id, '_tga_enq_status', in_array( $status, $allowed_statuses, true ) ? $status : 'new' );
		update_post_meta( $post_id, '_tga_enq_admin_notes', sanitize_textarea_field( wp_unslash( $_POST['tga_enq_admin_notes'] ?? '' ) ) );
	}
}
add_action( 'save_post', 'tga_save_post_meta' );

/**
 * Custom Admin Columns for Enquiries, 360° Themes, Services, and Packages.
 */
function tga_enquiry_columns( array $columns ): array {
	return array(
		'cb'        => '<input type="checkbox" />',
		'ref'       => __( 'Reference', 'the-grand-affair' ),
		'title'     => __( 'Client Name', 'the-grand-affair' ),
		'email'     => __( 'Email', 'the-grand-affair' ),
		'event'     => __( 'Celebration & Theme', 'the-grand-affair' ),
		'status'    => __( 'Status', 'the-grand-affair' ),
		'date'      => __( 'Received', 'the-grand-affair' ),
	);
}
add_filter( 'manage_tga_enquiry_posts_columns', 'tga_enquiry_columns' );

/**
 * Populate Enquiries custom admin columns.
 *
 * @param string $column  Column slug.
 * @param int    $post_id Enquiry post ID.
 */
function tga_render_enquiry_column( string $column, int $post_id ): void {
	if ( 'ref' === $column ) {
		echo '<code>' . esc_html( get_post_meta( $post_id, '_tga_enq_reference', true ) ?: '—' ) . '</code>';
	} elseif ( 'email' === $column ) {
		$email = get_post_meta( $post_id, '_tga_enq_email', true );
		echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
	} elseif ( 'event' === $column ) {
		$ev    = get_post_meta( $post_id, '_tga_enq_event_type', true );
		$theme = get_post_meta( $post_id, '_tga_enq_theme', true );
		echo esc_html( trim( $ev . ( $theme ? ' · ' . $theme : '' ) ) ?: '—' );
	} elseif ( 'status' === $column ) {
		$status = get_post_meta( $post_id, '_tga_enq_status', true ) ?: 'new';
		echo '<span class="tga-status-badge tga-status-' . esc_attr( $status ) . '">' . esc_html( ucwords( str_replace( '_', ' ', $status ) ) ) . '</span>';
	}
}
add_action( 'manage_tga_enquiry_posts_custom_column', 'tga_render_enquiry_column', 10, 2 );

/**
 * Custom Admin Columns for 360° Themes & Services.
 */
function tga_theme_columns( array $columns ): array {
	return array(
		'cb'      => '<input type="checkbox" />',
		'title'   => __( 'Theme Title', 'the-grand-affair' ),
		'venue'   => __( '360° Environment', 'the-grand-affair' ),
		'markers' => __( 'Hotspots', 'the-grand-affair' ),
		'status'  => __( 'Active on Site', 'the-grand-affair' ),
		'order'   => __( 'Order', 'the-grand-affair' ),
	);
}
add_filter( 'manage_tga_theme_posts_columns', 'tga_theme_columns' );

/**
 * Render 360° Theme column content.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function tga_render_theme_column( string $column, int $post_id ): void {
	if ( 'venue' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_tga_theme_venue_name', true ) ?: '—' );
	} elseif ( 'markers' === $column ) {
		$hs = get_post_meta( $post_id, '_tga_theme_hotspots', true );
		echo is_array( $hs ) ? (int) count( $hs ) : 0;
	} elseif ( 'status' === $column ) {
		$en = get_post_meta( $post_id, '_tga_theme_enabled', true );
		echo ( '' === $en || '1' === $en )
			? '<span class="tga-status-badge tga-status-quoted">' . esc_html__( 'Enabled', 'the-grand-affair' ) . '</span>'
			: '<span class="tga-status-badge tga-status-archived">' . esc_html__( 'Hidden', 'the-grand-affair' ) . '</span>';
	} elseif ( 'order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_tga_theme_posts_custom_column', 'tga_render_theme_column', 10, 2 );
