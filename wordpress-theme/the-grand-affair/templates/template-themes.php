<?php
/**
 * Template Name: Theme Archive Gallery
 *
 * Interactive category filtering paired with full `tga_theme` showcases,
 * linking directly to 360° previews and pre-filled Consultation dossiers.
 *
 * @package TheGrandAffair
 */

get_header();

$themes      = tga_get_themes();
$categories  = tga_get_theme_categories();
$exp_url     = tga_get_template_page_url( 'templates/template-experience.php', 'experience' );
$contact_url = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => __( 'Theme Gallery', 'the-grand-affair' ),
			'title'       => __( 'Curated worlds of *atmosphere and craft*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Each signature aesthetic serves as an architectural starting point—custom-calibrated to your venue, season, and personal narrative.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="themes-page">
		<section class="section">
			<div class="container">
				<div class="themes-filter" role="group" aria-label="<?php esc_attr_e( 'Filter themes by aesthetic', 'the-grand-affair' ); ?>">
					<button type="button" class="themes-filter__btn is-active" data-tga-theme-filter="all"><?php esc_html_e( 'All Worlds', 'the-grand-affair' ); ?></button>
					<?php foreach ( $categories as $category ) : ?>
						<?php
						$category_slug = is_array( $category ) ? $category['slug'] : $category->slug;
						$category_name = is_array( $category ) ? $category['name'] : $category->name;
						?>
						<button type="button" class="themes-filter__btn" data-tga-theme-filter="<?php echo esc_attr( $category_slug ); ?>"><?php echo esc_html( $category_name ); ?></button>
					<?php endforeach; ?>
				</div>

				<div class="themes-archive">
					<?php foreach ( $themes as $idx => $theme ) : ?>
						<div class="theme-showcase reveal" data-reveal data-tga-theme-card data-category="<?php echo esc_attr( $theme['category_group'] ); ?>">
							<article id="<?php echo esc_attr( $theme['slug'] ); ?>" class="theme-showcase__card">
								<div class="editorial-frame theme-showcase__media">
									<?php if ( ! empty( $theme['use_placeholder'] ) || empty( $theme['preview_image'] ) ) : ?>
										<div class="theme-showcase__placeholder" role="img" aria-label="<?php echo esc_attr( $theme['title'] ); ?>">
											<span class="theme-showcase__placeholder-title"><?php echo esc_html( $theme['title'] ); ?></span>
											<span class="theme-showcase__placeholder-note"><?php esc_html_e( 'Interactive 360° Preview Available', 'the-grand-affair' ); ?></span>
										</div>
									<?php else : ?>
										<img src="<?php echo esc_url( $theme['preview_image'] ); ?>" alt="<?php echo esc_attr( $theme['image_alt'] ); ?>" loading="lazy" />
									<?php endif; ?>
									<span class="theme-showcase__index"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
								</div>

								<div class="theme-showcase__body">
									<div class="theme-showcase__top">
										<div>
											<?php if ( ! empty( $theme['mood'] ) ) : ?>
												<span class="theme-showcase__mood"><?php echo esc_html( $theme['mood'] ); ?></span>
											<?php endif; ?>
											<h2 class="section-heading"><?php echo esc_html( $theme['title'] ); ?></h2>
										</div>
										<?php if ( ! empty( $theme['palette'] ) ) : ?>
											<div class="theme-showcase__palette">
												<div class="theme-showcase__dots">
													<?php foreach ( (array) $theme['palette'] as $hex ) : ?>
														<span class="swatch swatch--lg" style="background-color:<?php echo esc_attr( $hex ); ?>;"></span>
													<?php endforeach; ?>
												</div>
												<?php if ( ! empty( $theme['palette_names'] ) ) : ?>
													<small><?php echo esc_html( $theme['palette_names'] ); ?></small>
												<?php endif; ?>
											</div>
										<?php endif; ?>
									</div>

									<?php if ( ! empty( $theme['venue_fit'] ) ) : ?>
										<p class="theme-showcase__venue">
											<?php esc_html_e( 'Ideal Settings:', 'the-grand-affair' ); ?> <strong><?php echo esc_html( $theme['venue_fit'] ); ?></strong>
										</p>
									<?php endif; ?>

									<p class="body-copy"><?php echo esc_html( $theme['description'] ); ?></p>

									<?php if ( ! empty( $theme['details'] ) ) : ?>
										<ul class="theme-showcase__details">
											<?php foreach ( $theme['details'] as $detail ) : ?>
												<li>
													<?php echo tga_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php echo esc_html( $detail ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>

									<div class="theme-showcase__actions">
										<a href="<?php echo esc_url( add_query_arg( 'theme', $theme['title'], $contact_url ) ); ?>" class="btn btn--primary">
											<span><?php echo esc_html( sprintf( __( 'Enquire About %s', 'the-grand-affair' ), $theme['title'] ) ); ?></span>
											<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</a>
										<a href="<?php echo esc_url( add_query_arg( 'theme', $theme['slug'], $exp_url ) ); ?>" class="btn btn--outline">
											<?php echo tga_icon( 'compass', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php esc_html_e( 'Preview in 360° Studio', 'the-grand-affair' ); ?></span>
										</a>
									</div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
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
