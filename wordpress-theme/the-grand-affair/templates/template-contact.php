<?php
/**
 * Template Name: Private Enquiry & Contact Page
 *
 * Renders the customizable enquiry form alongside editable Direct Concierge
 * office addresses, telephones, electronic mail, appointment hours, and socials.
 *
 * @package TheGrandAffair
 */

get_header();

$opts    = tga_get_options();
$socials = array();
if ( ! empty( $opts['social_instagram'] ) ) {
	$socials[] = array( 'label' => 'Instagram', 'href' => $opts['social_instagram'], 'icon' => 'instagram' );
}
if ( ! empty( $opts['social_pinterest'] ) ) {
	$socials[] = array( 'label' => 'Pinterest', 'href' => $opts['social_pinterest'], 'icon' => 'globe' );
}
if ( ! empty( $opts['social_linkedin'] ) ) {
	$socials[] = array( 'label' => 'LinkedIn', 'href' => $opts['social_linkedin'], 'icon' => 'globe' );
}

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => __( 'Private Inquiries', 'the-grand-affair' ),
			'title'       => __( 'Initiate a dialogue with *our directors*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Share the date, destination, and atmosphere you envision. Private salon appointments are welcomed Tuesday through Saturday.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="contact-page">
		<section class="section">
			<div class="container contact-layout">
				<div class="contact-form-panel reveal" data-reveal>
					<div class="contact-form-panel__head">
						<?php if ( ! empty( $opts['enquiry_form_eyebrow'] ) ) : ?>
							<span class="eyebrow eyebrow--burgundy"><?php echo esc_html( $opts['enquiry_form_eyebrow'] ); ?></span>
						<?php endif; ?>
						<h2 class="section-heading"><?php echo esc_html( $opts['enquiry_form_heading'] ?: __( 'Tell us about your celebration', 'the-grand-affair' ) ); ?></h2>
					</div>

					<?php get_template_part( 'parts/enquiry-form' ); ?>
				</div>

				<aside class="contact-sidebar reveal reveal-delay-1" data-reveal>
					<div class="contact-card">
						<span class="eyebrow"><?php esc_html_e( 'Ateliers & Salons', 'the-grand-affair' ); ?></span>
						<h3 class="contact-card__title"><?php esc_html_e( 'Direct Concierge', 'the-grand-affair' ); ?></h3>

						<ul class="contact-card__list">
							<?php if ( ! empty( $opts['contact_address'] ) ) : ?>
								<li>
									<?php echo tga_icon( 'map-pin', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<strong><?php echo esc_html( $opts['contact_primary_title'] ?: __( 'Primary Salon', 'the-grand-affair' ) ); ?></strong>
										<span><?php echo esc_html( $opts['contact_address'] ); ?></span>
									</div>
								</li>
							<?php endif; ?>

							<?php if ( ! empty( $opts['contact_secondary_address'] ) ) : ?>
								<li>
									<?php echo tga_icon( 'map-pin', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<strong><?php echo esc_html( $opts['contact_secondary_title'] ?: __( 'International Salon', 'the-grand-affair' ) ); ?></strong>
										<span><?php echo esc_html( $opts['contact_secondary_address'] ); ?></span>
									</div>
								</li>
							<?php endif; ?>

							<?php if ( ! empty( $opts['contact_phone'] ) || ! empty( $opts['contact_secondary_phone'] ) ) : ?>
								<li>
									<?php echo tga_icon( 'phone', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<strong><?php esc_html_e( 'Telephone', 'the-grand-affair' ); ?></strong>
										<?php if ( ! empty( $opts['contact_phone'] ) ) : ?>
											<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $opts['contact_phone'] ) ); ?>"><?php echo esc_html( $opts['contact_phone'] ); ?></a>
										<?php endif; ?>
										<?php if ( ! empty( $opts['contact_secondary_phone'] ) ) : ?>
											<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $opts['contact_secondary_phone'] ) ); ?>"><?php echo esc_html( $opts['contact_secondary_phone'] ); ?></a>
										<?php endif; ?>
									</div>
								</li>
							<?php endif; ?>

							<?php if ( ! empty( $opts['contact_email'] ) ) : ?>
								<li>
									<?php echo tga_icon( 'mail', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<strong><?php esc_html_e( 'Electronic Mail', 'the-grand-affair' ); ?></strong>
										<a href="mailto:<?php echo esc_attr( $opts['contact_email'] ); ?>"><?php echo esc_html( $opts['contact_email'] ); ?></a>
									</div>
								</li>
							<?php endif; ?>

							<?php if ( ! empty( $opts['contact_hours'] ) ) : ?>
								<li>
									<?php echo tga_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<strong><?php esc_html_e( 'Salon Hours', 'the-grand-affair' ); ?></strong>
										<span><?php echo esc_html( $opts['contact_hours'] ); ?></span>
									</div>
								</li>
							<?php endif; ?>
						</ul>

						<?php if ( ! empty( $socials ) ) : ?>
							<hr class="contact-card__rule" />
							<div class="contact-card__socials">
								<span class="contact-card__social-label"><?php esc_html_e( 'Follow The Archive', 'the-grand-affair' ); ?></span>
								<div class="contact-card__social-links">
									<?php foreach ( $socials as $social ) : ?>
										<a href="<?php echo esc_url( $social['href'] ); ?>" target="_blank" rel="noreferrer" class="contact-social-pill">
											<?php echo tga_icon( $social['icon'], 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $social['label'] ); ?></span>
										</a>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</aside>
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
