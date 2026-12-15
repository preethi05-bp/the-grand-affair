<?php
/**
 * Homepage Section 2: Atelier Introduction & Philosophy Pillars.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts      = tga_get_options();
$img_id    = ! empty( $opts['about_image_id'] ) ? (int) $opts['about_image_id'] : 0;
$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : ( TGA_THEME_URI . '/assets/images/atelier-design.jpg' );
$cta_url   = ! empty( $opts['about_cta_url'] ) ? $opts['about_cta_url'] : tga_get_template_page_url( 'templates/template-about.php', 'about' );
$pillars   = (array) ( $opts['philosophy_pillars'] ?? array() );
?>
<section id="atelier-story" class="section home-about">
	<div class="container home-about__grid">
		<div class="home-about__media-col reveal" data-reveal>
			<div class="editorial-frame home-about__frame">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $opts['about_caption'] ?: $opts['brand_name'] ); ?>" loading="lazy" />
			</div>
			<?php if ( ! empty( $opts['about_caption'] ) ) : ?>
				<p class="home-about__caption"><?php echo esc_html( $opts['about_caption'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="home-about__content-col reveal reveal-delay-1" data-reveal>
			<?php if ( ! empty( $opts['about_eyebrow'] ) ) : ?>
				<span class="eyebrow eyebrow--burgundy"><?php echo esc_html( $opts['about_eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2 class="section-heading">
				<?php echo wp_kses( tga_format_editorial_text( (string) $opts['about_heading'], (string) $opts['about_italic_word'] ), array( 'em' => array() ) ); ?>
			</h2>
			<?php if ( ! empty( $opts['about_lead'] ) ) : ?>
				<p class="lead-copy"><?php echo esc_html( $opts['about_lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $opts['about_body'] ) ) : ?>
				<p class="body-copy"><?php echo esc_html( $opts['about_body'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $pillars ) ) : ?>
				<div class="home-about__pillars">
					<?php foreach ( $pillars as $pillar ) : ?>
						<div class="home-pillar">
							<span class="home-pillar__num"><?php echo esc_html( $pillar['number'] ?? '' ); ?></span>
							<div>
								<h3><?php echo esc_html( $pillar['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $pillar['description'] ?? '' ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $opts['about_cta_text'] ) ) : ?>
				<div class="home-about__cta">
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--outline">
						<span><?php echo esc_html( $opts['about_cta_text'] ); ?></span>
						<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
