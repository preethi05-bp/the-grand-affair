<?php
/**
 * Safe One-Click Demo Content Importer & Theme Activation Assistant.
 *
 * Creates initial editable Pages, Primary/Footer Navigation Menus, Services,
 * Planning Packages, Gallery categories/items, and all 6 360° Event Themes,
 * sideloading bundled assets cleanly into WordPress Media Library.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Show an unobtrusive setup prompt right after theme activation until demo import or dismissal.
 */
function tga_activation_admin_notice(): void {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'tga_demo_imported' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && false !== strpos( $screen->id, 'tga-studio' ) ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'Welcome to Atelier Studio (The Grand Affair Theme).', 'the-grand-affair' ); ?></strong>
			<?php esc_html_e( 'Install the complete page layout, menus, services, gallery, and 360° event themes in one click.', 'the-grand-affair' ); ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tga-studio&tab=overview' ) ); ?>" class="button button-primary" style="margin-left:8px;vertical-align:baseline;"><?php esc_html_e( 'Open Setup Center', 'the-grand-affair' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'tga_activation_admin_notice' );

/**
 * Handle one-click demo import form submission securely.
 */
function tga_handle_demo_import_request(): void {
	if ( ! isset( $_POST['tga_studio_action'] ) || 'import_demo' !== $_POST['tga_studio_action'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized access.', 'the-grand-affair' ) );
	}
	check_admin_referer( 'tga_run_demo_import', 'tga_demo_import_nonce' );

	tga_run_demo_import();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'     => 'tga-studio',
				'tab'      => 'overview',
				'imported' => '1',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'tga_handle_demo_import_request' );

/**
 * Sideload a local theme asset into WordPress Media Library idempotently.
 *
 * @param string $relative_path Relative path inside theme folder (e.g. assets/images/event-wedding.jpg).
 * @param string $title         Attachment title.
 * @return int Attachment ID or 0 on failure.
 */
function tga_import_media_asset( string $relative_path, string $title = '' ): int {
	$source_file = TGA_THEME_DIR . '/' . ltrim( $relative_path, '/' );
	if ( ! file_exists( $source_file ) ) {
		return 0;
	}

	$filename = basename( $source_file );
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'meta_key'       => '_tga_demo_asset',
			'meta_value'     => $relative_path,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$dest_path = trailingslashit( $upload_dir['path'] ) . wp_unique_filename( $upload_dir['path'], $filename );
	if ( ! copy( $source_file, $dest_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $filename );
	$att_id   = wp_insert_attachment(
		array(
			'guid'           => trailingslashit( $upload_dir['url'] ) . basename( $dest_path ),
			'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
			'post_title'     => $title ?: preg_replace( '/\.[^.]+$/', '', $filename ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest_path
	);

	if ( is_wp_error( $att_id ) || ! $att_id ) {
		return 0;
	}

	$meta = wp_generate_attachment_metadata( $att_id, $dest_path );
	if ( is_array( $meta ) ) {
		wp_update_attachment_metadata( $att_id, $meta );
	}
	update_post_meta( $att_id, '_tga_demo_asset', $relative_path );

	return (int) $att_id;
}

/**
 * Create core pages, assign page templates, populate CPTs, and wire menus idempotently.
 */
function tga_run_demo_import(): void {
	// 1. Create Pages with assigned Templates.
	$pages_spec = array(
		'home'       => array( 'title' => 'Home', 'template' => '' ),
		'about'      => array( 'title' => 'About', 'template' => 'templates/template-about.php' ),
		'events'     => array( 'title' => 'Events', 'template' => 'templates/template-services.php' ),
		'themes'     => array( 'title' => 'Themes', 'template' => 'templates/template-themes.php' ),
		'experience' => array( 'title' => '360° Experience', 'template' => 'templates/template-experience.php' ),
		'packages'   => array( 'title' => 'Packages', 'template' => 'templates/template-packages.php' ),
		'gallery'    => array( 'title' => 'Gallery', 'template' => 'templates/template-gallery.php' ),
		'contact'    => array( 'title' => 'Contact', 'template' => 'templates/template-contact.php' ),
	);

	$page_ids = array();
	$order    = 1;
	foreach ( $pages_spec as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$page_ids[ $slug ] = $existing->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'menu_order'   => $order,
					'post_content' => '',
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				$page_ids[ $slug ] = (int) $pid;
			}
		}

		if ( ! empty( $page_ids[ $slug ] ) && '' !== $cfg['template'] ) {
			update_post_meta( $page_ids[ $slug ], '_wp_page_template', $cfg['template'] );
		}
		++$order;
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $page_ids['home'] );
	}

	// 2. Wire Primary & Footer Menus if unset.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'Main Navigation';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

		if ( $menu_id > 0 && empty( wp_get_nav_menu_items( $menu_id ) ) ) {
			foreach ( $pages_spec as $slug => $cfg ) {
				if ( empty( $page_ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $cfg['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// 3. Populate Services CPT if empty.
	if ( empty( get_posts( array( 'post_type' => 'tga_service', 'post_status' => 'any', 'posts_per_page' => 1 ) ) ) ) {
		foreach ( tga_get_default_services() as $idx => $svc ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'tga_service',
					'post_status'  => 'publish',
					'post_title'   => $svc['title'],
					'post_name'    => $svc['slug'],
					'post_content' => $svc['content'],
					'menu_order'   => $idx + 1,
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				update_post_meta( $pid, '_tga_service_number', $svc['number'] );
				update_post_meta( $pid, '_tga_service_subtitle', $svc['subtitle'] );
				update_post_meta( $pid, '_tga_service_price', $svc['price'] );
				update_post_meta( $pid, '_tga_service_highlights', implode( "\n", $svc['highlights'] ) );
				update_post_meta( $pid, '_tga_service_enabled', '1' );
				wp_set_object_terms( $pid, array( $svc['title'] ), 'tga_service_category' );

				$img_rel = 'assets/images/' . basename( $svc['image_url'] );
				$att_id  = tga_import_media_asset( $img_rel, $svc['title'] );
				if ( $att_id ) {
					set_post_thumbnail( $pid, $att_id );
				}
			}
		}
	}

	// 4. Populate Packages CPT if empty.
	if ( empty( get_posts( array( 'post_type' => 'tga_package', 'post_status' => 'any', 'posts_per_page' => 1 ) ) ) ) {
		foreach ( tga_get_default_packages() as $idx => $pkg ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'tga_package',
					'post_status'  => 'publish',
					'post_title'   => $pkg['title'],
					'post_name'    => $pkg['slug'],
					'post_content' => $pkg['description'],
					'menu_order'   => $idx + 1,
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				update_post_meta( $pid, '_tga_pkg_tier', $pkg['tier'] );
				update_post_meta( $pid, '_tga_pkg_subtitle', $pkg['subtitle'] );
				update_post_meta( $pid, '_tga_pkg_price', $pkg['price'] );
				update_post_meta( $pid, '_tga_pkg_ideal', $pkg['ideal_for'] );
				update_post_meta( $pid, '_tga_pkg_inclusions', implode( "\n", $pkg['inclusions'] ) );
				update_post_meta( $pid, '_tga_pkg_featured', $pkg['featured'] ? '1' : '0' );
				update_post_meta( $pid, '_tga_pkg_enabled', '1' );
			}
		}
	}

	// 5. Populate Gallery CPT & Categories if empty.
	if ( empty( get_posts( array( 'post_type' => 'tga_gallery', 'post_status' => 'any', 'posts_per_page' => 1 ) ) ) ) {
		foreach ( tga_get_default_gallery_items() as $idx => $item ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'tga_gallery',
					'post_status' => 'publish',
					'post_title'  => $item['title'],
					'menu_order'  => $idx + 1,
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				update_post_meta( $pid, '_tga_gallery_media_type', 'image' );
				update_post_meta( $pid, '_tga_gallery_caption', $item['caption'] );
				update_post_meta( $pid, '_tga_gallery_featured', ! empty( $item['featured'] ) ? '1' : '0' );
				wp_set_object_terms( $pid, array( $item['category'] ), 'tga_gallery_category' );

				$img_rel = 'assets/images/' . basename( $item['image_url'] );
				$att_id  = tga_import_media_asset( $img_rel, $item['title'] );
				if ( $att_id ) {
					set_post_thumbnail( $pid, $att_id );
				}
			}
		}
	}

	// 6. Populate 360° Event Themes CPT if empty.
	if ( empty( get_posts( array( 'post_type' => 'tga_theme', 'post_status' => 'any', 'posts_per_page' => 1 ) ) ) ) {
		foreach ( tga_get_default_themes() as $idx => $thm ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'tga_theme',
					'post_status'  => 'publish',
					'post_title'   => $thm['title'],
					'post_name'    => $thm['slug'],
					'post_content' => $thm['description'],
					'menu_order'   => $idx + 1,
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				update_post_meta( $pid, '_tga_theme_category_group', $thm['category_group'] );
				wp_set_object_terms( $pid, array( $thm['category_group'] ), 'tga_theme_category' );
				update_post_meta( $pid, '_tga_theme_venue_name', $thm['venue_name'] );
				update_post_meta( $pid, '_tga_theme_mood', $thm['mood'] );
				update_post_meta( $pid, '_tga_theme_venue_fit', $thm['venue_fit'] );
				update_post_meta( $pid, '_tga_theme_palette_names', $thm['palette_names'] );
				update_post_meta( $pid, '_tga_theme_color_1', $thm['palette'][0] );
				update_post_meta( $pid, '_tga_theme_color_2', $thm['palette'][1] );
				update_post_meta( $pid, '_tga_theme_color_3', $thm['palette'][2] );
				update_post_meta( $pid, '_tga_theme_experience_desc', $thm['experience_desc'] );
				update_post_meta( $pid, '_tga_theme_details', implode( "\n", $thm['details'] ) );
				update_post_meta( $pid, '_tga_theme_enabled', '1' );
				update_post_meta( $pid, '_tga_theme_initial_yaw', $thm['initial_yaw'] );
				update_post_meta( $pid, '_tga_theme_initial_pitch', $thm['initial_pitch'] );
				update_post_meta( $pid, '_tga_theme_use_placeholder', ! empty( $thm['use_placeholder'] ) ? '1' : '0' );
				update_post_meta( $pid, '_tga_theme_hotspots', $thm['hotspots'] );

				if ( ! empty( $thm['preview_image'] ) && empty( $thm['use_placeholder'] ) ) {
					$img_rel = 'assets/images/' . basename( $thm['preview_image'] );
					$att_id  = tga_import_media_asset( $img_rel, $thm['title'] . ' Preview' );
					if ( $att_id ) {
						set_post_thumbnail( $pid, $att_id );
					}
				}
				if ( ! empty( $thm['panorama_src'] ) ) {
					$pano_rel = 'assets/panoramas/' . basename( $thm['panorama_src'] );
					$pano_id  = tga_import_media_asset( $pano_rel, $thm['title'] . ' 360 Panorama' );
					if ( $pano_id ) {
						update_post_meta( $pid, '_tga_theme_panorama_id', $pano_id );
						update_post_meta( $pid, '_tga_theme_panorama_url', wp_get_attachment_url( $pano_id ) );
					} else {
						update_post_meta( $pid, '_tga_theme_panorama_url', $thm['panorama_src'] );
					}
				}
			}
		}
	}

	// 7. Import Atelier About photo for immediate Media Library editing.
	$about_att = tga_import_media_asset( 'assets/images/atelier-design.jpg', 'Atelier Design Studio Table' );
	if ( $about_att ) {
		$opts                   = tga_get_options();
		$opts['about_image_id'] = $about_att;
		update_option( 'tga_theme_options', $opts );
	}

	update_option( 'tga_demo_imported', gmdate( 'c' ) );
}
