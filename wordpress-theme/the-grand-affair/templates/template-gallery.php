<?php
/**
 * Template Name: Curated Gallery Showcase
 *
 * Displays filterable photography and films managed through the Gallery CPT.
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
			'eyebrow'     => __( 'Visual Archive', 'the-grand-affair' ),
			'title'       => __( 'Selected commissions & *editorial moments*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Architectural florals, candlelit banquet tablescapes, and atmospheric environments crafted for enduring memory.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="gallery-page">
		<section class="section">
			<div class="container">
				<?php get_template_part( 'parts/gallery-grid' ); ?>
			</div>
		</section>

		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<section class="section section--champagne">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
