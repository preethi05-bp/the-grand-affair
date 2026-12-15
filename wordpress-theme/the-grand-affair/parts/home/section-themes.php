<?php
/**
 * Homepage Section 4: Signature Themes Showcase Grid.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = tga_get_options();
$themes     = tga_get_themes();
$featured_themes = array_values( array_filter( $themes, static function ( $theme ) {
	return ! empty( $theme['featured'] );
} ) );
if ( ! empty( $featured_themes ) ) {
	$themes = $featured_themes;
}
if ( empty( $themes ) ) {
	return;
}

$themes_url = tga_get_template_page_url( 'templates/template-themes.php', 'themes' );
?>
<section class="section home-themes">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'eyebrow'      => $opts['themes_eyebrow'],
					'title'        => $opts['themes_heading'],
					'italic_word'  => $opts['themes_italic_word'],
					'description'  => $opts['themes_description'],
					'action_url'   => $themes_url,
					'action_label' => $opts['themes_cta_text'] ?: __( 'Explore All Themes', 'the-grand-affair' ),
				)
			);
			?>
		</div>

		<div class="themes-grid">
			<?php foreach ( $themes as $idx => $theme ) : ?>
				<div class="theme-card reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
					<a href="<?php echo esc_url( $themes_url . '#' . $theme['slug'] ); ?>" class="theme-card__link">
						<div class="editorial-frame theme-card__media">
							<?php if ( ! empty( $theme['preview_image'] ) ) : ?>
								<img src="<?php echo esc_url( $theme['preview_image'] ); ?>" alt="<?php echo esc_attr( $theme['image_alt'] ); ?>" loading="lazy" />
							<?php else : ?>
								<div class="theme-showcase__placeholder">
									<span class="theme-showcase__placeholder-title"><?php echo esc_html( $theme['title'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $theme['mood'] ) ) : ?>
								<span class="theme-card__mood"><?php echo esc_html( $theme['mood'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="theme-card__body">
							<div class="theme-card__header">
								<h3><?php echo esc_html( $theme['title'] ); ?></h3>
								<?php if ( ! empty( $theme['palette'] ) ) : ?>
									<div class="theme-card__swatches" aria-label="<?php echo esc_attr( $theme['palette_names'] ); ?>">
										<?php foreach ( (array) $theme['palette'] as $hex ) : ?>
											<span class="swatch" style="background-color:<?php echo esc_attr( $hex ); ?>;"></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $theme['venue_fit'] ) ) : ?>
								<p class="theme-card__venue"><?php echo esc_html( $theme['venue_fit'] ); ?></p>
							<?php endif; ?>
							<p class="theme-card__desc"><?php echo esc_html( $theme['description'] ); ?></p>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
