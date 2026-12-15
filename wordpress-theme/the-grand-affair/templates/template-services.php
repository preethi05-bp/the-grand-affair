<?php
/**
 * Template Name: Services & Celebrations Portfolio
 *
 * Displays all active `tga_service` offerings in alternating architectural cards,
 * with starting pricing, highlights, enquiry pre-fills, and optional Gutenberg content.
 *
 * @package TheGrandAffair
 */

get_header();

$services    = tga_get_services();
$themes_url  = tga_get_template_page_url( 'templates/template-themes.php', 'themes' );
$contact_url = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );
$service_categories = get_terms(
	array(
		'taxonomy'   => 'tga_service_category',
		'hide_empty' => true,
	)
);
if ( is_wp_error( $service_categories ) ) {
	$service_categories = array();
}

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => __( 'Celebration Portfolio', 'the-grand-affair' ),
			'title'       => __( 'Every gathering composed with *editorial poise*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Explore our curated celebration services, bespoke spatial direction, and full-weekend production capabilities.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="events-page">
		<section class="section events-showcase">
			<div class="container events-showcase__list">
				<?php if ( ! empty( $service_categories ) ) : ?>
					<div class="themes-filter" role="group" aria-label="<?php esc_attr_e( 'Filter celebrations by category', 'the-grand-affair' ); ?>">
						<button type="button" class="themes-filter__btn is-active" data-tga-service-filter="all"><?php esc_html_e( 'All Celebrations', 'the-grand-affair' ); ?></button>
						<?php foreach ( $service_categories as $category ) : ?>
							<button type="button" class="themes-filter__btn" data-tga-service-filter="<?php echo esc_attr( $category->slug ); ?>"><?php echo esc_html( $category->name ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php foreach ( $services as $idx => $event ) : ?>
					<div class="event-detail reveal <?php echo ( $idx % 2 === 1 ) ? 'event-detail--reversed' : ''; ?>" data-reveal data-tga-service-card data-category="<?php echo esc_attr( $event['category_slug'] ?? '' ); ?>">
						<article id="<?php echo esc_attr( $event['slug'] ); ?>" class="event-detail__inner">
							<div class="event-detail__media-column">
								<div class="editorial-frame event-detail__media">
									<?php if ( ! empty( $event['image_url'] ) ) : ?>
										<img src="<?php echo esc_url( $event['image_url'] ); ?>" alt="<?php echo esc_attr( $event['image_alt'] ); ?>" loading="lazy" />
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $event['gallery'] ) ) : ?>
									<div class="event-detail__gallery">
										<?php foreach ( $event['gallery'] as $gallery_image ) : ?>
											<img src="<?php echo esc_url( $gallery_image ); ?>" alt="<?php echo esc_attr( $event['title'] ); ?>" loading="lazy" />
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="event-detail__body">
								<div class="event-detail__meta">
									<span><?php echo esc_html( $event['number'] ); ?></span>
									<span><?php echo esc_html( $event['price'] ); ?></span>
								</div>

								<h2 class="section-heading"><?php echo esc_html( $event['title'] ); ?></h2>
								<?php if ( ! empty( $event['subtitle'] ) ) : ?>
									<p class="event-detail__subtitle"><?php echo esc_html( $event['subtitle'] ); ?></p>
								<?php endif; ?>
								<p class="body-copy"><?php echo esc_html( $event['content'] ); ?></p>

								<?php if ( ! empty( $event['highlights'] ) ) : ?>
									<ul class="event-detail__highlights">
										<?php foreach ( $event['highlights'] as $item ) : ?>
											<li>
												<?php echo tga_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<span><?php echo esc_html( $item ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="event-detail__actions">
									<a href="<?php echo esc_url( add_query_arg( 'event', $event['title'], $contact_url ) ); ?>" class="btn btn--primary">
										<span><?php echo esc_html( sprintf( __( 'Enquire About %s', 'the-grand-affair' ), $event['title'] ) ); ?></span>
										<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
									<a href="<?php echo esc_url( $themes_url ); ?>" class="btn btn--outline">
										<span><?php esc_html_e( 'Explore Matching Themes', 'the-grand-affair' ); ?></span>
									</a>
								</div>
							</div>
						</article>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<section class="section section--ivory-soft">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
