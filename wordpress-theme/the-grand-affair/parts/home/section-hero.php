<?php
/**
 * Homepage Section 1: Cinematic Video / Editorial Animated Hero.
 *
 * Strictly preserves the warm ivory contrast, multi-directional espresso scrim,
 * cursor parallax, reveal animations, and NEVER falls back to the old dining-table image.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts           = tga_get_options();
$brand_label    = $opts['hero_top_label'] ?: $opts['brand_name'];
$eyebrow        = $opts['hero_eyebrow'] ?: '';
$line1          = $opts['hero_headline_line1'] ?: '';
$line2          = $opts['hero_headline_line2'] ?: '';
$description    = $opts['hero_description'] ?: '';
$media_type     = $opts['hero_media_type'] ?: 'video';
$video_src      = ! empty( $opts['hero_video_url'] ) ? $opts['hero_video_url'] : ( TGA_THEME_URI . '/assets/videos/hero-wedding.mp4' );
$image_src      = ! empty( $opts['hero_image_url'] ) ? $opts['hero_image_url'] : '';
$themes_url     = ! empty( $opts['hero_primary_cta_url'] ) ? $opts['hero_primary_cta_url'] : tga_get_template_page_url( 'templates/template-themes.php', 'themes' );
$contact_url    = ! empty( $opts['hero_secondary_cta_url'] ) ? $opts['hero_secondary_cta_url'] : add_query_arg( 'event', 'Weddings', tga_get_template_page_url( 'templates/template-contact.php', 'contact' ) );
$parallax       = ! empty( $opts['hero_enable_parallax'] );
$animations     = ! empty( $opts['hero_enable_animations'] );
?>
<section
	class="hero hero--cinematic <?php echo $animations ? '' : 'hero--no-motion'; ?>"
	data-tga-hero
	data-parallax="<?php echo $parallax ? '1' : '0'; ?>"
>
	<div class="hero__media" data-tga-hero-media>
		<?php if ( 'video' === $media_type && '' !== $video_src ) : ?>
			<video
				class="hero__video"
				data-tga-hero-video
				src="<?php echo esc_url( $video_src ); ?>"
				autoplay
				muted
				loop
				playsinline
				preload="auto"
				aria-hidden="true"
			></video>
		<?php elseif ( 'image' === $media_type && '' !== $image_src ) : ?>
			<img
				src="<?php echo esc_url( $image_src ); ?>"
				alt=""
				class="hero__video is-ready"
				aria-hidden="true"
			/>
		<?php endif; ?>
		<div class="hero__overlay"></div>
		<div class="hero__reveal-veil" aria-hidden="true"></div>
	</div>

	<div class="container hero__content">
		<?php if ( '' !== $brand_label ) : ?>
			<div class="hero__top-meta">
				<span class="hero__brand-rule" aria-hidden="true"></span>
				<span class="hero__brand"><?php echo esc_html( $brand_label ); ?></span>
				<span class="hero__brand-rule" aria-hidden="true"></span>
			</div>
		<?php endif; ?>

		<div class="hero__center">
			<?php if ( '' !== $eyebrow ) : ?>
				<span class="hero__chapter"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>

			<?php if ( '' !== $line1 || '' !== $line2 ) : ?>
				<h1 class="hero__title">
					<?php if ( '' !== $line1 ) : ?>
						<span class="hero__title-line">
							<span class="hero__title-inner"><?php echo esc_html( $line1 ); ?></span>
						</span>
					<?php endif; ?>
					<?php if ( '' !== $line2 ) : ?>
						<span class="hero__title-line">
							<em class="hero__title-inner hero__title-inner--em"><?php echo esc_html( $line2 ); ?></em>
						</span>
					<?php endif; ?>
				</h1>
			<?php endif; ?>

			<?php if ( '' !== $description ) : ?>
				<p class="hero__description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<div class="hero__actions">
				<?php if ( ! empty( $opts['hero_primary_cta_text'] ) ) : ?>
					<a href="<?php echo esc_url( $themes_url ); ?>" class="btn btn--light hero__btn">
						<span><?php echo esc_html( $opts['hero_primary_cta_text'] ); ?></span>
						<?php echo tga_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $opts['hero_secondary_cta_text'] ) ) : ?>
					<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn--outline-light hero__btn">
						<span><?php echo esc_html( $opts['hero_secondary_cta_text'] ); ?></span>
						<?php echo tga_icon( 'arrow-up-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="hero__bottom">
			<a href="#atelier-story" class="hero__scroll-cue">
				<span><?php echo esc_html( $opts['hero_scroll_label'] ?: __( 'Scroll to Explore', 'the-grand-affair' ) ); ?></span>
				<span class="hero__scroll-mark" aria-hidden="true">
					<?php echo tga_icon( 'arrow-down', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
			</a>
		</div>
	</div>
</section>
