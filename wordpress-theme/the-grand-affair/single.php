<?php
/**
 * Single Post / CPT Entry Template.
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
			'eyebrow' => get_the_date(),
			'title'   => get_the_title(),
		)
	);
	?>
	<section class="section">
		<div class="container container--narrow entry-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="editorial-frame" style="margin-bottom:2rem;">
					<?php the_post_thumbnail( 'full' ); ?>
				</div>
			<?php endif; ?>
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
