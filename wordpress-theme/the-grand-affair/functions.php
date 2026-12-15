<?php
/**
 * The Grand Affair functions and definitions.
 *
 * Modular bootstrap loading WordPress supports, Custom Post Types, Customizer,
 * Admin Studio dashboard, block patterns, demo content importer, and assets.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TGA_THEME_VERSION', '1.0.0' );
define( 'TGA_THEME_DIR', untrailingslashit( get_template_directory() ) );
define( 'TGA_THEME_URI', untrailingslashit( get_template_directory_uri() ) );

// Load modular theme architecture.
require_once TGA_THEME_DIR . '/inc/defaults.php';
require_once TGA_THEME_DIR . '/inc/post-types.php';
require_once TGA_THEME_DIR . '/inc/data-queries.php';
require_once TGA_THEME_DIR . '/inc/customizer.php';
require_once TGA_THEME_DIR . '/inc/admin-dashboard.php';
require_once TGA_THEME_DIR . '/inc/enquiry-handler.php';
require_once TGA_THEME_DIR . '/inc/chatbot-handler.php';
require_once TGA_THEME_DIR . '/inc/demo-importer.php';
require_once TGA_THEME_DIR . '/inc/block-patterns.php';

/**
 * Configure theme supports, navigation menus, and image sizes.
 */
function tga_setup_theme(): void {
	load_theme_textdomain( 'the-grand-affair', TGA_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'the-grand-affair' ),
			'footer'  => __( 'Footer Atelier Links', 'the-grand-affair' ),
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Supplemental Content', 'the-grand-affair' ),
			'id'            => 'tga-footer-widgets',
			'description'   => __( 'Optional Gutenberg blocks or widgets displayed above the footer copyright row.', 'the-grand-affair' ),
			'before_widget' => '<div id="%1$s" class="footer__widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer__col-title">',
			'after_title'   => '</h3>',
		)
	);

	add_image_size( 'tga-editorial-card', 1000, 750, true );
	add_image_size( 'tga-editorial-portrait', 900, 1125, true );

	add_editor_style(
		array(
			'assets/css/tokens.css',
			'assets/css/global.css',
			'assets/css/components.css',
		)
	);
}
add_action( 'after_setup_theme', 'tga_setup_theme' );

/**
 * Register curated Google Fonts URL respecting client-selected font pairings.
 *
 * @return string
 */
function tga_get_google_fonts_url(): string {
	$heading = tga_get_option( 'font_heading', 'Cormorant Garamond' );
	$body    = tga_get_option( 'font_body', 'Plus Jakarta Sans' );

	$heading_specs = array(
		'Cormorant Garamond' => 'Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500',
		'Playfair Display'   => 'Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500',
		'Cinzel'             => 'Cinzel:wght@400;500;600;700',
		'EB Garamond'        => 'EB+Garamond:ital,wght@0,400;0,500;0,600;1,400',
		'Bodoni Moda'        => 'Bodoni+Moda:ital,wght@0,400;0,500;0,600;1,400',
	);

	$body_specs = array(
		'Plus Jakarta Sans' => 'Plus+Jakarta+Sans:wght@300;400;500;600',
		'Inter'             => 'Inter:wght@300;400;500;600',
		'DM Sans'           => 'DM+Sans:wght@300;400;500;600',
		'Work Sans'         => 'Work+Sans:wght@300;400;500;600',
		'Lora'              => 'Lora:ital,wght@0,400;0,500;1,400',
	);

	$families   = array();
	$families[] = $heading_specs[ $heading ] ?? $heading_specs['Cormorant Garamond'];
	$families[] = $body_specs[ $body ] ?? $body_specs['Plus Jakarta Sans'];

	return 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';
}

/**
 * Generate runtime CSS custom properties from Admin / Customizer settings.
 *
 * @return string
 */
function tga_get_dynamic_css(): string {
	$opts          = tga_get_options();
	$primary       = sanitize_hex_color( (string) $opts['color_primary'] ) ?: '#4A1822';
	$primary_deep  = sanitize_hex_color( (string) $opts['color_primary_deep'] ) ?: '#2E0D14';
	$gold          = sanitize_hex_color( (string) $opts['color_accent_gold'] ) ?: '#A68446';
	$gold_light    = sanitize_hex_color( (string) $opts['color_accent_gold_light'] ) ?: '#C6A86E';
	$ivory         = sanitize_hex_color( (string) $opts['color_bg_ivory'] ) ?: '#FAF7F2';
	$champagne     = sanitize_hex_color( (string) $opts['color_bg_champagne'] ) ?: '#EFE7DA';
	$ink           = sanitize_hex_color( (string) $opts['color_ink'] ) ?: '#1C1716';
	$heading_font  = preg_replace( '/[^a-zA-Z0-9\s\-]/', '', (string) $opts['font_heading'] );
	$body_font     = preg_replace( '/[^a-zA-Z0-9\s\-]/', '', (string) $opts['font_body'] );
	$btn_radius    = max( 0, min( 40, (int) $opts['border_radius_btn'] ) );
	$card_radius   = max( 0, min( 32, (int) $opts['border_radius_card'] ) );
	$max_width     = max( 1040, min( 1680, (int) $opts['container_max_width'] ) );
	$overlay_alpha = max( 0.05, min( 0.9, ( (int) $opts['hero_overlay_opacity'] ) / 100 ) );

	$spacing_map = array(
		'compact'   => 'clamp(3.25rem, 6vw, 5.5rem)',
		'editorial' => 'clamp(4.5rem, 8.5vw, 8.5rem)',
		'expansive' => 'clamp(5.5rem, 10.5vw, 10.5rem)',
	);
	$section_space = $spacing_map[ $opts['section_spacing'] ] ?? $spacing_map['editorial'];

	return sprintf(
		":root {\n" .
		"  --color-ivory: %1\$s;\n" .
		"  --color-champagne: %2\$s;\n" .
		"  --color-burgundy: %3\$s;\n" .
		"  --color-burgundy-deep: %4\$s;\n" .
		"  --color-gold: %5\$s;\n" .
		"  --color-gold-light: %6\$s;\n" .
		"  --color-ink: %7\$s;\n" .
		"  --font-serif: '%8\$s', Georgia, 'Times New Roman', serif;\n" .
		"  --font-sans: '%9\$s', -apple-system, BlinkMacSystemFont, sans-serif;\n" .
		"  --btn-radius: %10\$dpx;\n" .
		"  --card-radius: %11\$dpx;\n" .
		"  --container-max: %12\$dpx;\n" .
		"  --section-space: %13\$s;\n" .
		"  --hero-overlay-opacity: %14\$.2f;\n" .
		"}",
		$ivory,
		$champagne,
		$primary,
		$primary_deep,
		$gold,
		$gold_light,
		$ink,
		esc_html( $heading_font ?: 'Cormorant Garamond' ),
		esc_html( $body_font ?: 'Plus Jakarta Sans' ),
		$btn_radius,
		$card_radius,
		$max_width,
		$section_space,
		$overlay_alpha
	);
}

/**
 * Enqueue frontend fonts, stylesheets, Three.js 360 viewer, and interactive scripts.
 */
function tga_enqueue_assets(): void {
	wp_enqueue_style( 'tga-fonts', tga_get_google_fonts_url(), array(), null );
	wp_enqueue_style( 'tga-tokens', TGA_THEME_URI . '/assets/css/tokens.css', array( 'tga-fonts' ), TGA_THEME_VERSION );
	wp_enqueue_style( 'tga-global', TGA_THEME_URI . '/assets/css/global.css', array( 'tga-tokens' ), TGA_THEME_VERSION );
	wp_enqueue_style( 'tga-components', TGA_THEME_URI . '/assets/css/components.css', array( 'tga-global' ), TGA_THEME_VERSION );
	wp_enqueue_style( 'tga-pages', TGA_THEME_URI . '/assets/css/pages.css', array( 'tga-components' ), TGA_THEME_VERSION );
	wp_enqueue_style( 'tga-panorama-360', TGA_THEME_URI . '/assets/css/panorama-360.css', array( 'tga-pages' ), TGA_THEME_VERSION );
	wp_enqueue_style( 'tga-theme-style', get_stylesheet_uri(), array( 'tga-panorama-360' ), TGA_THEME_VERSION );

	if ( tga_get_option( 'chatbot_enabled', true ) ) {
		wp_enqueue_style( 'tga-chatbot', TGA_THEME_URI . '/assets/css/chatbot.css', array( 'tga-theme-style' ), TGA_THEME_VERSION );
	}

	wp_add_inline_style( 'tga-tokens', tga_get_dynamic_css() );

	wp_enqueue_script( 'tga-main', TGA_THEME_URI . '/assets/js/main.js', array(), TGA_THEME_VERSION, true );
	wp_enqueue_script( 'tga-enquiry', TGA_THEME_URI . '/assets/js/enquiry-form.js', array(), TGA_THEME_VERSION, true );
	wp_enqueue_script( 'tga-panorama-viewer', TGA_THEME_URI . '/assets/js/panorama-viewer.js', array(), TGA_THEME_VERSION, true );

	$contact_url = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );
	$exp_url     = tga_get_template_page_url( 'templates/template-experience.php', 'experience' );

	if ( tga_get_option( 'chatbot_enabled', true ) ) {
		wp_enqueue_script( 'tga-chatbot', TGA_THEME_URI . '/assets/js/chatbot.js', array(), TGA_THEME_VERSION, true );
		wp_localize_script(
			'tga-chatbot',
			'tgaChatbotConfig',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'tga_chatbot_message' ),
				'isConfigured' => tga_is_chatbot_webhook_configured(),
				'contactUrl'   => $contact_url,
				'i18n'         => array(
					'minimizeLabel'    => __( 'Minimize concierge window', 'the-grand-affair' ),
					'restoreLabel'     => __( 'Restore concierge window', 'the-grand-affair' ),
					'minimizeTitle'    => __( 'Minimize', 'the-grand-affair' ),
					'restoreTitle'     => __( 'Restore', 'the-grand-affair' ),
					'connectionError'  => __( 'We could not reach our concierge desk right now. Please try again in a moment.', 'the-grand-affair' ),
					'unconfiguredText' => __( 'Our live digital concierge is currently unavailable. Please leave us a private note on our Contact page and our directors will reply promptly.', 'the-grand-affair' ),
				),
			)
		);
	}

	wp_localize_script(
		'tga-enquiry',
		'tgaEnquiryConfig',
		array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'tga_submit_enquiry' ),
			'brandName'      => tga_get_option( 'brand_name', 'THE GRAND AFFAIR' ),
			'errorMessage'   => tga_get_option( 'enquiry_error_message' ),
			'successHeading' => tga_get_option( 'enquiry_success_heading' ),
			'successMessage' => tga_get_option( 'enquiry_success_message' ),
			'customOptions'  => tga_get_design_customization_options(),
		)
	);

	wp_localize_script(
		'tga-panorama-viewer',
		'tgaViewerConfig',
		array(
			'threeModuleUrl'  => TGA_THEME_URI . '/assets/vendor/three/three.module.min.js',
			'brandName'       => tga_get_option( 'brand_name', 'THE GRAND AFFAIR' ),
			'contactUrl'      => $contact_url,
			'experienceUrl'   => $exp_url,
			'scenes'          => tga_get_themes(),
			'designOptions'   => tga_get_design_customization_options(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tga_enqueue_assets' );

/**
 * Mark panorama-viewer.js as ES module cleanly for local Three.js import.
 *
 * @param string $tag    Script HTML tag.
 * @param string $handle Registered script handle.
 * @param string $src    Script source URI.
 * @return string
 */
function tga_script_type_module( string $tag, string $handle, string $src ): string {
	if ( 'tga-panorama-viewer' === $handle ) {
		return str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'tga_script_type_module', 10, 3 );

/**
 * Enqueue WordPress Admin dashboard styles, Media Library picker, and color picker scripts.
 *
 * @param string $hook Current admin screen hook suffix.
 */
function tga_enqueue_admin_assets( string $hook ): void {
	$screen            = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_tga_post_type  = $screen && in_array( $screen->post_type, array( 'tga_service', 'tga_package', 'tga_gallery', 'tga_theme', 'tga_enquiry' ), true );
	$is_tga_admin_page = false !== strpos( $hook, 'tga-studio' );

	if ( ! $is_tga_post_type && ! $is_tga_admin_page ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'tga-admin', TGA_THEME_URI . '/assets/css/admin.css', array( 'wp-color-picker' ), TGA_THEME_VERSION );
	wp_enqueue_script( 'tga-admin', TGA_THEME_URI . '/assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), TGA_THEME_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'tga_enqueue_admin_assets' );

/**
 * Output body class identifying homepage vs subpage transparent navbar handling.
 *
 * @param array<int, string> $classes Body CSS classes.
 * @return array<int, string>
 */
function tga_body_classes( array $classes ): array {
	if ( is_front_page() && tga_get_option( 'header_transparent_home', true ) ) {
		$classes[] = 'tga-has-hero-header';
	}
	return $classes;
}
add_filter( 'body_class', 'tga_body_classes' );

/**
 * Register a clean inline SVG icon helper to avoid external icon dependencies.
 *
 * @param string $name Icon identifier.
 * @param int    $size Pixel dimension.
 * @return string SVG markup.
 */
function tga_icon( string $name, int $size = 15 ): string {
	$s = (int) $size;
	$icons = array(
		'arrow-right' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		'arrow-up-right' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>',
		'arrow-down' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>',
		'check' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
		'compass' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
		'eye' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.636-7 10-7 10 7 10 7-3.636 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
		'sparkles' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>',
		'send' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>',
		'map-pin' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
		'phone' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'mail' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
		'clock' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
		'instagram' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>',
		'globe' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
		'menu' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
		'close' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
		'minus' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14"/></svg>',
		'plus' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>',
		'rotate' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>',
		'expand'          => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" x2="14" y1="3" y2="10"/><line x1="3" x2="10" y1="21" y2="14"/></svg>',
		'message-square'  => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
		'maximize-2'      => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" x2="14" y1="3" y2="10"/><line x1="3" x2="10" y1="21" y2="14"/></svg>',
		'send-horizontal' => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.714 3.048a.498.498 0 0 0-.683.627l2.843 7.627a2 2 0 0 1 0 1.396l-2.842 7.627a.498.498 0 0 0 .682.627l18-8.5a.5.5 0 0 0 0-.904z"/><path d="M6 12h16"/></svg>',
		'box'             => '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
	);

	return $icons[ $name ] ?? '';
}
