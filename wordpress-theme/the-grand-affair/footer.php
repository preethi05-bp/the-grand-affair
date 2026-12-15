<?php
/**
 * Theme Footer Template.
 *
 * Two-band architectural burgundy footer reading editable branding, menus,
 * salon contact info, social profiles, and copyright directly from options.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = tga_get_options();
$brand_name = $opts['brand_name'] ?: get_bloginfo( 'name' );
$cta_url    = ! empty( $opts['footer_commission_cta_url'] ) ? $opts['footer_commission_cta_url'] : tga_get_template_page_url( 'templates/template-contact.php', 'contact' );
$copyright  = str_replace(
	array( '{year}', '{brand}' ),
	array( gmdate( 'Y' ), $brand_name ),
	(string) ( $opts['footer_copyright'] ?: '© {year} {brand}. All rights reserved.' )
);

// Retrieve footer navigation menu items or fall back to primary page links.
$footer_links = array();
$locations    = get_nav_menu_locations();
$menu_loc     = ! empty( $locations['footer'] ) ? (int) $locations['footer'] : (int) ( $locations['primary'] ?? 0 );
if ( $menu_loc ) {
	$raw_items = wp_get_nav_menu_items( $menu_loc );
	if ( is_array( $raw_items ) ) {
		foreach ( $raw_items as $item ) {
			$footer_links[] = array(
				'label' => $item->title,
				'url'   => $item->url,
			);
		}
	}
}
if ( empty( $footer_links ) ) {
	$footer_links = array(
		array( 'label' => __( 'Home', 'the-grand-affair' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'About', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-about.php', 'about' ) ),
		array( 'label' => __( 'Events', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-services.php', 'events' ) ),
		array( 'label' => __( 'Themes', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-themes.php', 'themes' ) ),
		array( 'label' => __( '360° Experience', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-experience.php', 'experience' ) ),
		array( 'label' => __( 'Packages', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-packages.php', 'packages' ) ),
		array( 'label' => __( 'Gallery', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-gallery.php', 'gallery' ) ),
		array( 'label' => __( 'Contact', 'the-grand-affair' ), 'url' => $cta_url ),
	);
}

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
?>
	</main><!-- #main-content -->

	<footer class="footer">
		<div class="container">
			<div class="footer__top">
				<div class="footer__intro">
					<?php if ( ! empty( $opts['footer_commission_eyebrow'] ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( $opts['footer_commission_eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="footer__headline">
						<?php echo wp_kses( tga_format_editorial_text( (string) $opts['footer_commission_headline'] ), array( 'em' => array() ) ); ?>
					</h2>
					<?php if ( ! empty( $opts['footer_commission_description'] ) ) : ?>
						<p class="footer__lead"><?php echo esc_html( $opts['footer_commission_description'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="footer__cta-wrap">
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--light">
						<span><?php echo esc_html( $opts['footer_commission_cta_text'] ?: __( 'Request a Private Consultation', 'the-grand-affair' ) ); ?></span>
						<?php echo tga_icon( 'arrow-up-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
			</div>

			<?php if ( is_active_sidebar( 'tga-footer-widgets' ) ) : ?>
				<div class="footer__widgets">
					<?php dynamic_sidebar( 'tga-footer-widgets' ); ?>
				</div>
			<?php endif; ?>

			<hr class="footer__rule" />

			<div class="footer__grid">
				<div class="footer__col footer__col--brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo">
						<?php echo esc_html( $brand_name ); ?>
					</a>
					<?php if ( ! empty( $opts['brand_tagline'] ) ) : ?>
						<p class="footer__tagline"><?php echo esc_html( $opts['brand_tagline'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $opts['brand_cities'] ) ) : ?>
						<p class="footer__cities"><?php echo esc_html( $opts['brand_cities'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="footer__col">
					<h3 class="footer__col-title"><?php esc_html_e( 'Atelier', 'the-grand-affair' ); ?></h3>
					<ul class="footer__links">
						<?php foreach ( $footer_links as $link ) : ?>
							<li>
								<a href="<?php echo esc_url( $link['url'] ); ?>" class="footer__link">
									<?php echo esc_html( $link['label'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="footer__col">
					<h3 class="footer__col-title"><?php esc_html_e( 'Salons', 'the-grand-affair' ); ?></h3>
					<ul class="footer__details">
						<?php if ( ! empty( $opts['contact_address'] ) ) : ?>
							<li>
								<?php echo tga_icon( 'map-pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $opts['contact_address'] ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( ! empty( $opts['contact_secondary_address'] ) ) : ?>
							<li>
								<?php echo tga_icon( 'map-pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $opts['contact_secondary_address'] ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( ! empty( $opts['contact_phone'] ) ) : ?>
							<li>
								<?php echo tga_icon( 'phone', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $opts['contact_phone'] ) ); ?>"><?php echo esc_html( $opts['contact_phone'] ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( ! empty( $opts['contact_email'] ) ) : ?>
							<li>
								<?php echo tga_icon( 'mail', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="mailto:<?php echo esc_attr( $opts['contact_email'] ); ?>"><?php echo esc_html( $opts['contact_email'] ); ?></a>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<div class="footer__col">
					<h3 class="footer__col-title"><?php esc_html_e( 'Journal & Social', 'the-grand-affair' ); ?></h3>
					<?php if ( ! empty( $socials ) ) : ?>
						<ul class="footer__links">
							<?php foreach ( $socials as $social ) : ?>
								<li>
									<a href="<?php echo esc_url( $social['href'] ); ?>" target="_blank" rel="noreferrer" class="footer__social-link">
										<?php echo tga_icon( $social['icon'], 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $social['label'] ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $opts['contact_hours'] ) ) : ?>
						<p class="footer__hours"><?php echo esc_html( $opts['contact_hours'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<hr class="footer__rule" />

			<div class="footer__bottom">
				<p><?php echo esc_html( $copyright ); ?></p>
				<?php if ( ! empty( $opts['footer_craft_note'] ) ) : ?>
					<p class="footer__craft-note"><?php echo esc_html( $opts['footer_craft_note'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</footer>
</div><!-- .app-shell -->

<!-- Lightweight Accessible Lightbox Modal for Gallery -->
<div class="tga-lightbox" id="tga-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Gallery Preview', 'the-grand-affair' ); ?>">
	<div class="tga-lightbox__backdrop" data-tga-lightbox-close></div>
	<div class="tga-lightbox__dialog">
		<button type="button" class="tga-lightbox__close" data-tga-lightbox-close aria-label="<?php esc_attr_e( 'Close preview', 'the-grand-affair' ); ?>">
			<?php echo tga_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<div class="tga-lightbox__media" data-tga-lightbox-media></div>
		<div class="tga-lightbox__caption">
			<span class="eyebrow" data-tga-lightbox-cat></span>
			<h3 data-tga-lightbox-title></h3>
			<p data-tga-lightbox-desc></p>
		</div>
	</div>
</div>

<?php get_template_part( 'parts/chatbot' ); ?>

<?php wp_footer(); ?>
</body>
</html>
