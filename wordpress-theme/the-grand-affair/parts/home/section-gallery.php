<?php
/**
 * Homepage Section: Curated Celebration Gallery.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = tga_get_options();
$gallery_url = ! empty( $opts['gallery_cta_url'] ) ? $opts['gallery_cta_url'] : tga_get_template_page_url( 'templates/template-gallery.php', 'gallery' );
?>
<section class="section home-gallery">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'eyebrow'      => $opts['gallery_eyebrow'],
					'title'        => $opts['gallery_heading'],
					'italic_word'  => $opts['gallery_italic_word'],
					'description'  => $opts['gallery_description'],
					'action_url'   => $gallery_url,
					'action_label' => $opts['gallery_cta_text'],
				)
			);
			?>
		</div>
		<?php get_template_part( 'parts/gallery-grid' ); ?>
	</div>
</section>
