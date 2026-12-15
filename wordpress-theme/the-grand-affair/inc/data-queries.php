<?php
/**
 * Structured CPT Queries with Automatic Default Demo Fallbacks.
 *
 * Retrieves client-managed Services, Packages, 360° Themes, and Gallery items.
 * If zero custom entries exist yet, seamlessly returns theme defaults so the
 * design renders completely immediately after activation.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Query active Services & Celebrations ordered by menu_order.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_services(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'tga_service',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	if ( empty( $posts ) ) {
		return tga_get_default_services();
	}

	$services = array();
	$index    = 1;
	foreach ( $posts as $post ) {
		$enabled = get_post_meta( $post->ID, '_tga_service_enabled', true );
		if ( '0' === $enabled ) {
			continue;
		}
		$highlights_raw = (string) get_post_meta( $post->ID, '_tga_service_highlights', true );
		$highlights     = array_values( array_filter( array_map( 'trim', explode( "\n", $highlights_raw ) ) ) );
		$thumb_url      = get_the_post_thumbnail_url( $post->ID, 'large' );
		$number         = get_post_meta( $post->ID, '_tga_service_number', true );
		$service_terms  = wp_get_post_terms( $post->ID, 'tga_service_category', array( 'fields' => 'all' ) );
		$service_term   = ! is_wp_error( $service_terms ) && ! empty( $service_terms ) ? $service_terms[0] : null;
		$gallery_ids    = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, '_tga_service_gallery_ids', true ) ) );
		$gallery_images = array();
		foreach ( $gallery_ids as $gallery_id ) {
			$gallery_image = wp_get_attachment_image_url( $gallery_id, 'large' );
			if ( $gallery_image ) {
				$gallery_images[] = $gallery_image;
			}
		}

		$services[] = array(
			'id'         => $post->ID,
			'slug'       => $post->post_name,
			'number'     => '' !== $number ? $number : sprintf( '%02d', $index ),
			'title'      => get_the_title( $post ),
			'subtitle'   => (string) get_post_meta( $post->ID, '_tga_service_subtitle', true ),
			'price'      => (string) get_post_meta( $post->ID, '_tga_service_price', true ),
			'content'    => wp_strip_all_tags( apply_filters( 'the_content', $post->post_content ) ),
			'highlights' => $highlights,
			'image_url'  => $thumb_url ? $thumb_url : '',
			'image_alt'  => get_post_meta( get_post_thumbnail_id( $post->ID ), '_wp_attachment_image_alt', true ) ?: get_the_title( $post ),
			'category'   => $service_term ? $service_term->name : '',
			'category_slug' => $service_term ? $service_term->slug : '',
			'gallery'    => $gallery_images,
		);
		++$index;
	}

	return $services;
}

/**
 * Query active Planning Packages ordered by menu_order.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_packages(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'tga_package',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	if ( empty( $posts ) ) {
		return tga_get_default_packages();
	}

	$packages = array();
	foreach ( $posts as $post ) {
		$enabled = get_post_meta( $post->ID, '_tga_pkg_enabled', true );
		if ( '0' === $enabled ) {
			continue;
		}
		$inclusions_raw = (string) get_post_meta( $post->ID, '_tga_pkg_inclusions', true );
		$inclusions     = array_values( array_filter( array_map( 'trim', explode( "\n", $inclusions_raw ) ) ) );

		$packages[] = array(
			'id'          => $post->ID,
			'slug'        => $post->post_name,
			'tier'        => (string) ( get_post_meta( $post->ID, '_tga_pkg_tier', true ) ?: 'Tier' ),
			'title'       => get_the_title( $post ),
			'subtitle'    => (string) get_post_meta( $post->ID, '_tga_pkg_subtitle', true ),
			'ideal_for'   => (string) get_post_meta( $post->ID, '_tga_pkg_ideal', true ),
			'price'       => (string) get_post_meta( $post->ID, '_tga_pkg_price', true ),
			'description' => wp_strip_all_tags( apply_filters( 'the_content', $post->post_content ) ),
			'inclusions'  => $inclusions,
			'featured'    => '1' === get_post_meta( $post->ID, '_tga_pkg_featured', true ),
			'cta_text'    => (string) get_post_meta( $post->ID, '_tga_pkg_cta_text', true ),
			'cta_url'     => (string) get_post_meta( $post->ID, '_tga_pkg_cta_url', true ),
		);
	}

	return $packages;
}

/**
 * Query active 360° Event Themes & Hotspot architecture.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_themes(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'tga_theme',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	if ( empty( $posts ) ) {
		return tga_get_default_themes();
	}

	$themes = array();
	foreach ( $posts as $post ) {
		$enabled = get_post_meta( $post->ID, '_tga_theme_enabled', true );
		if ( '0' === $enabled ) {
			continue;
		}

		$pano_id  = (int) get_post_meta( $post->ID, '_tga_theme_panorama_id', true );
		$theme_terms = wp_get_post_terms( $post->ID, 'tga_theme_category', array( 'fields' => 'all' ) );
		$theme_term  = ! is_wp_error( $theme_terms ) && ! empty( $theme_terms ) ? $theme_terms[0] : null;
		$pano_url = $pano_id ? wp_get_attachment_url( $pano_id ) : '';
		if ( ! $pano_url ) {
			$pano_url = (string) get_post_meta( $post->ID, '_tga_theme_panorama_url', true );
		}

		$preview_url = get_the_post_thumbnail_url( $post->ID, 'large' );
		if ( ! $preview_url ) {
			$preview_url = (string) get_post_meta( $post->ID, '_tga_theme_fallback_thumb', true );
		}

		$details_raw = (string) get_post_meta( $post->ID, '_tga_theme_details', true );
		$details     = array_values( array_filter( array_map( 'trim', explode( "\n", $details_raw ) ) ) );

		$hotspots_meta = get_post_meta( $post->ID, '_tga_theme_hotspots', true );
		$hotspots      = array();
		if ( is_array( $hotspots_meta ) ) {
			foreach ( $hotspots_meta as $hs ) {
				if ( empty( $hs['label'] ) ) {
					continue;
				}
				$u          = isset( $hs['u'] ) ? (float) $hs['u'] : 0.5;
				$v          = isset( $hs['v'] ) ? (float) $hs['v'] : 0.5;
				$hotspots[] = tga_build_hotspot(
					(string) ( $hs['id'] ?? sanitize_title( $hs['label'] ) ),
					(string) ( $hs['type'] ?? 'Stage' ),
					(string) $hs['label'],
					$u,
					$v,
					(string) ( $hs['summary'] ?? '' )
				);
			}
		}

		$c1 = get_post_meta( $post->ID, '_tga_theme_color_1', true ) ?: '#FAF7F2';
		$c2 = get_post_meta( $post->ID, '_tga_theme_color_2', true ) ?: '#4A1822';
		$c3 = get_post_meta( $post->ID, '_tga_theme_color_3', true ) ?: '#A68446';

		$use_placeholder = '1' === get_post_meta( $post->ID, '_tga_theme_use_placeholder', true );

		$themes[] = array(
			'id'              => $post->ID,
			'slug'            => $post->post_name,
			'title'           => get_the_title( $post ),
			'category_group'  => $theme_term ? $theme_term->slug : (string) ( get_post_meta( $post->ID, '_tga_theme_category_group', true ) ?: 'palatial-heritage' ),
			'category_label'  => $theme_term ? $theme_term->name : '',
			'venue_name'      => (string) ( get_post_meta( $post->ID, '_tga_theme_venue_name', true ) ?: get_the_title( $post ) ),
			'mood'            => (string) get_post_meta( $post->ID, '_tga_theme_mood', true ),
			'venue_fit'       => (string) get_post_meta( $post->ID, '_tga_theme_venue_fit', true ),
			'palette'         => array( $c1, $c2, $c3 ),
			'palette_names'   => (string) get_post_meta( $post->ID, '_tga_theme_palette_names', true ),
			'description'     => wp_strip_all_tags( apply_filters( 'the_content', $post->post_content ) ),
			'experience_desc' => (string) get_post_meta( $post->ID, '_tga_theme_experience_desc', true ) ?: wp_strip_all_tags( $post->post_content ),
			'details'         => $details,
			'preview_image'   => $preview_url ?: '',
			'image_alt'       => get_post_meta( get_post_thumbnail_id( $post->ID ), '_wp_attachment_image_alt', true ) ?: get_the_title( $post ),
			'panorama_src'    => $pano_url ?: '',
			'initial_yaw'     => (int) ( get_post_meta( $post->ID, '_tga_theme_initial_yaw', true ) ?: 180 ),
			'initial_pitch'   => (int) ( get_post_meta( $post->ID, '_tga_theme_initial_pitch', true ) ?: 2 ),
			'use_placeholder' => $use_placeholder && ! $preview_url,
			'featured'        => '1' === get_post_meta( $post->ID, '_tga_theme_featured', true ),
			'hotspots'        => $hotspots,
		);
	}

	return $themes;
}

/**
 * Return the editable theme categories used by the theme archive filters.
 *
 * @return array<int, WP_Term>|array<int, array<string, string>>
 */
function tga_get_theme_categories(): array {
	$terms = get_terms(
		array(
			'taxonomy'   => 'tga_theme_category',
			'hide_empty' => false,
		)
	);

	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		return $terms;
	}

	return array(
		array( 'slug' => 'palatial-heritage', 'name' => __( 'Palatial & Heritage', 'the-grand-affair' ) ),
		array( 'slug' => 'botanical-coastal', 'name' => __( 'Botanical & Coastal', 'the-grand-affair' ) ),
		array( 'slug' => 'contemporary-ethereal', 'name' => __( 'Contemporary & Ethereal', 'the-grand-affair' ) ),
	);
}

/**
 * Query Gallery Items with categories for the curated Gallery Page.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_gallery_items(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'tga_gallery',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	if ( empty( $posts ) ) {
		return tga_get_default_gallery_items();
	}

	$items = array();
	foreach ( $posts as $post ) {
		$terms      = wp_get_post_terms( $post->ID, 'tga_gallery_category', array( 'fields' => 'names' ) );
		$category   = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : __( 'Archive', 'the-grand-affair' );
		$media_type = get_post_meta( $post->ID, '_tga_gallery_media_type', true ) ?: 'image';
		$video_url  = (string) get_post_meta( $post->ID, '_tga_gallery_video_url', true );
		$img_url    = get_the_post_thumbnail_url( $post->ID, 'large' ) ?: (string) get_post_meta( $post->ID, '_tga_gallery_fallback_image', true );

		$items[] = array(
			'id'         => $post->ID,
			'title'      => get_the_title( $post ),
			'category'   => $category,
			'media_type' => $media_type,
			'video_url'  => $video_url,
			'image_url'  => $img_url,
			'caption'    => (string) get_post_meta( $post->ID, '_tga_gallery_caption', true ),
			'featured'   => '1' === get_post_meta( $post->ID, '_tga_gallery_featured', true ),
		);
	}

	return $items;
}
