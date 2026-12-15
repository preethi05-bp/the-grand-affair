<?php
/**
 * Template Name: Commission Planning Packages
 *
 * Displays all active `tga_package` CPT dossiers plus editable atelier add-ons.
 *
 * @package TheGrandAffair
 */

get_header();

$opts        = tga_get_options();
$packages    = tga_get_packages();
$addons      = (array) ( $opts['bespoke_addons'] ?? array() );
$contact_url = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => __( 'Commission Structure', 'the-grand-affair' ),
			'title'       => __( 'Three tiers of *devoted stewardship*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Every celebration receives senior creative direction. Select the scope of partnership suited to your destination, timeline, and production complexity.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="packages-page">
		<section class="section">
			<div class="container">
				<div class="packages-detail-grid">
					<?php foreach ( $packages as $idx => $pkg ) : ?>
						<?php
						$package_url = ! empty( $pkg['cta_url'] ) ? $pkg['cta_url'] : add_query_arg( 'package', $pkg['title'], $contact_url );
						$package_cta = ! empty( $pkg['cta_text'] ) ? $pkg['cta_text'] : sprintf( __( 'Enquire About %s', 'the-grand-affair' ), $pkg['title'] );
						?>
						<div class="pkg-dossier <?php echo ! empty( $pkg['featured'] ) ? 'pkg-dossier--featured' : ''; ?> reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
							<div class="pkg-dossier__head">
								<div class="pkg-dossier__tier-row">
									<span><?php echo esc_html( $pkg['tier'] ); ?></span>
									<?php if ( ! empty( $pkg['featured'] ) ) : ?>
										<span class="pkg-dossier__badge">
											<?php echo tga_icon( 'sparkles', 11 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php esc_html_e( 'Most Requested', 'the-grand-affair' ); ?></span>
										</span>
									<?php endif; ?>
								</div>
								<h2><?php echo esc_html( $pkg['title'] ); ?></h2>
								<?php if ( ! empty( $pkg['subtitle'] ) ) : ?>
									<p class="pkg-dossier__subtitle"><?php echo esc_html( $pkg['subtitle'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $pkg['price'] ) ) : ?>
									<p class="pkg-dossier__investment"><?php echo esc_html( $pkg['price'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $pkg['ideal_for'] ) ) : ?>
									<p class="pkg-dossier__ideal"><?php echo esc_html__( 'Ideal for:', 'the-grand-affair' ) . ' ' . esc_html( $pkg['ideal_for'] ); ?></p>
								<?php endif; ?>
							</div>

							<hr class="editorial-rule" />

							<p class="body-copy"><?php echo esc_html( $pkg['description'] ); ?></p>

							<?php if ( ! empty( $pkg['inclusions'] ) ) : ?>
								<ul class="pkg-dossier__list">
									<?php foreach ( $pkg['inclusions'] as $item ) : ?>
										<li>
											<?php echo tga_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="pkg-dossier__cta">
								<a href="<?php echo esc_url( $package_url ); ?>" class="btn <?php echo ! empty( $pkg['featured'] ) ? 'btn--primary' : 'btn--outline'; ?>">
									<span><?php echo esc_html( $package_cta ); ?></span>
									<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $addons ) ) : ?>
			<section class="section section--champagne">
				<div class="container">
					<div class="reveal" data-reveal>
						<?php
						get_template_part(
							'parts/section-header',
							null,
							array(
								'eyebrow'     => __( 'Bespoke Commissions', 'the-grand-affair' ),
								'title'       => __( 'Tailored *atelier extensions*', 'the-grand-affair' ),
								'description' => __( 'Available alongside any planning tier to deepen spatial personalization and guest hospitality.', 'the-grand-affair' ),
							)
						);
						?>
					</div>

					<div class="addons-grid">
						<?php foreach ( $addons as $idx => $addon ) : ?>
							<div class="addon-card reveal reveal-delay-<?php echo (int) ( ( $idx % 2 ) + 1 ); ?>" data-reveal>
								<h3><?php echo esc_html( $addon['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $addon['description'] ?? '' ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<section class="section">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
