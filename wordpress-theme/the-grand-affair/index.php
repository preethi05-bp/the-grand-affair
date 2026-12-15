<?php
/**
 * Fallback Index & Blog Archive Template.
 *
 * @package TheGrandAffair
 */

get_header();

get_template_part(
	'parts/page-banner',
	null,
	array(
		'eyebrow'     => tga_get_option( 'brand_name' ),
		'title'       => is_home() && ! is_front_page() ? single_post_title( '', false ) : __( 'Editorial Journal', 'the-grand-affair' ),
		'description' => __( 'Seasonal notes, spatial compositions, and architectural perspectives.', 'the-grand-affair' ),
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="themes-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'theme-card' ); ?>>
						<a href="<?php the_permalink(); ?>" class="theme-card__link">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="editorial-frame theme-card__media">
									<?php the_post_thumbnail( 'large' ); ?>
								</div>
							<?php endif; ?>
							<div class="theme-card__body">
								<span class="theme-card__venue"><?php echo esc_html( get_the_date() ); ?></span>
								<h3><?php the_title(); ?></h3>
								<p class="theme-card__desc"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							</div>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="lead-copy"><?php esc_html_e( 'No editorial entries published yet.', 'the-grand-affair' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
