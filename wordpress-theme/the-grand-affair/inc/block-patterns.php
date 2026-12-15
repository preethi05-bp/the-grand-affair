<?php
/**
 * Gutenberg Block Patterns and Reusable Shortcodes.
 *
 * Registers native WordPress block patterns under "The Grand Affair" category
 * and dynamic shortcodes so clients can drop 360° viewers, enquiries, services,
 * themes, galleries, and packages into any newly created WordPress page.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom Gutenberg Block Pattern Category and Patterns.
 */
function tga_register_block_patterns(): void {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'the-grand-affair',
			array(
				'label' => __( 'The Grand Affair Atelier', 'the-grand-affair' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$patterns = array(
		'editorial-split'     => __( 'Atelier Editorial Story Split', 'the-grand-affair' ),
		'services-showcase'   => __( 'Dynamic Services Portfolio', 'the-grand-affair' ),
		'panorama-studio'     => __( 'Interactive 360° Venue Viewer', 'the-grand-affair' ),
		'packages-grid'       => __( 'Planning Packages Grid', 'the-grand-affair' ),
		'gallery-showcase'    => __( 'WordPress Media Library Gallery', 'the-grand-affair' ),
		'enquiry-commission'  => __( 'Private Enquiry Commission Dossier', 'the-grand-affair' ),
		'consultation-banner' => __( 'Deep Burgundy Consultation Callout', 'the-grand-affair' ),
	);

	foreach ( $patterns as $slug => $title ) {
		$file = TGA_THEME_DIR . '/patterns/' . $slug . '.php';
		if ( ! file_exists( $file ) ) {
			continue;
		}
		ob_start();
		include $file;
		$content = trim( (string) ob_get_clean() );
		if ( '' !== $content ) {
			register_block_pattern(
				'the-grand-affair/' . $slug,
				array(
					'title'      => $title,
					'categories' => array( 'the-grand-affair' ),
					'content'    => $content,
				)
			);
		}
	}
}
add_action( 'init', 'tga_register_block_patterns' );

/**
 * Shortcode helper wrapping template part output cleanly.
 */
function tga_render_template_part_string( string $slug, array $args = array() ): string {
	ob_start();
	get_template_part( $slug, null, $args );
	return (string) ob_get_clean();
}

add_shortcode(
	'tga_360_viewer',
	static function ( $atts ): string {
		$atts = shortcode_atts(
			array(
				'compact' => '0',
				'theme'   => '',
			),
			$atts,
			'tga_360_viewer'
		);
		return tga_render_template_part_string(
			'parts/panorama-viewer',
			array(
				'compact'       => '1' === $atts['compact'] || 'true' === $atts['compact'],
				'initial_theme' => sanitize_title( (string) $atts['theme'] ),
			)
		);
	}
);

add_shortcode(
	'tga_enquiry_form',
	static function (): string {
		return tga_render_template_part_string( 'parts/enquiry-form' );
	}
);

add_shortcode(
	'tga_services',
	static function (): string {
		return tga_render_template_part_string( 'parts/home/section-events', array( 'standalone' => true ) );
	}
);

add_shortcode(
	'tga_themes',
	static function (): string {
		return tga_render_template_part_string( 'parts/home/section-themes', array( 'standalone' => true ) );
	}
);

add_shortcode(
	'tga_packages',
	static function (): string {
		return tga_render_template_part_string( 'parts/home/section-packages', array( 'standalone' => true ) );
	}
);

add_shortcode(
	'tga_testimonials',
	static function (): string {
		return tga_render_template_part_string( 'parts/home/section-testimonials', array( 'standalone' => true ) );
	}
);

add_shortcode(
	'tga_gallery',
	static function (): string {
		return tga_render_template_part_string( 'parts/gallery-grid' );
	}
);
