<?php
/**
 * Homepage Section 6: Commission Planning Packages.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts         = tga_get_options();
$packages     = tga_get_packages();
if ( empty( $packages ) ) {
	return;
}

$packages_url = tga_get_template_page_url( 'templates/template-packages.php', 'packages' );
$contact_url  = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );
?>
<section class="section section--ivory-soft home-packages">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'align'       => 'center',
					'eyebrow'     => $opts['packages_eyebrow'],
					'title'       => $opts['packages_heading'],
					'italic_word' => $opts['packages_italic_word'],
					'description' => $opts['packages_description'],
				)
			);
			?>
		</div>

		<div class="packages-grid">
			<?php foreach ( $packages as $idx => $pkg ) : ?>
				<?php
				$package_url = ! empty( $pkg['cta_url'] ) ? $pkg['cta_url'] : add_query_arg( 'package', $pkg['title'], $contact_url );
				$package_cta = ! empty( $pkg['cta_text'] ) ? $pkg['cta_text'] : sprintf( __( 'Enquire About %s', 'the-grand-affair' ), $pkg['tier'] );
				?>
				<div class="package-card <?php echo ! empty( $pkg['featured'] ) ? 'package-card--featured' : ''; ?> reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
					<div class="package-card__top">
						<div class="package-card__tier-row">
							<span class="package-card__tier"><?php echo esc_html( $pkg['tier'] ); ?></span>
							<?php if ( ! empty( $pkg['featured'] ) ) : ?>
								<span class="package-card__badge">
									<?php echo tga_icon( 'sparkles', 11 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Signature Choice', 'the-grand-affair' ); ?></span>
								</span>
							<?php endif; ?>
						</div>
						<h3 class="package-card__name"><?php echo esc_html( $pkg['title'] ); ?></h3>
						<?php if ( ! empty( $pkg['subtitle'] ) ) : ?>
							<p class="package-card__subtitle"><?php echo esc_html( $pkg['subtitle'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $pkg['price'] ) ) : ?>
							<p class="package-card__investment"><?php echo esc_html( $pkg['price'] ); ?></p>
						<?php endif; ?>
					</div>

					<hr class="editorial-rule" />

					<p class="package-card__desc"><?php echo esc_html( $pkg['description'] ); ?></p>

					<?php if ( ! empty( $pkg['inclusions'] ) ) : ?>
						<ul class="package-card__list">
							<?php foreach ( array_slice( $pkg['inclusions'], 0, 4 ) as $item ) : ?>
								<li>
									<?php echo tga_icon( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<div class="package-card__actions">
						<a href="<?php echo esc_url( $package_url ); ?>" class="btn <?php echo ! empty( $pkg['featured'] ) ? 'btn--primary' : 'btn--outline'; ?>">
							<span><?php echo esc_html( $package_cta ); ?></span>
							<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<a href="<?php echo esc_url( $packages_url ); ?>" class="package-card__details-link">
							<?php esc_html_e( 'View Full Dossier', 'the-grand-affair' ); ?>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
