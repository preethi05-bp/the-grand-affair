<?php
/**
 * Standard Editable WordPress Page Template (Supports full Gutenberg customization).
 *
 * @package TheGrandAffair
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => tga_get_option( 'brand_name' ),
			'title'       => get_the_title(),
			'description' => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>
	<section class="section">
		<div class="container entry-content">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
