<?php
/**
 * Template Name: Atelier About Page
 *
 * Renders the About banner, studio story & editable metrics, philosophy pillars,
 * four-phase approach timeline, optional page content, and experience callout.
 *
 * @package TheGrandAffair
 */

get_header();

$opts       = tga_get_options();
$brand_name = $opts['brand_name'] ?: get_bloginfo( 'name' );
$img_id     = ! empty( $opts['about_image_id'] ) ? (int) $opts['about_image_id'] : 0;
$img_url    = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : ( TGA_THEME_URI . '/assets/images/atelier-design.jpg' );
$exp_url    = tga_get_template_page_url( 'templates/template-experience.php', 'experience' );
$contact_url = tga_get_template_page_url( 'templates/template-contact.php', 'contact' );

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'eyebrow'     => $opts['about_page_eyebrow'],
			'title'       => $opts['about_page_heading'],
			'description' => $opts['about_page_description'] ?: ( has_excerpt() ? get_the_excerpt() : sprintf(
				/* translators: 1: brand name 2: cities list */
				__( '%1$s partners with discerning couples, families, and cultural houses across %2$s to produce gatherings defined by clarity, emotion, and enduring beauty.', 'the-grand-affair' ),
				$brand_name,
				$opts['brand_cities']
			) ),
		)
	);
	?>
	<div class="about-page">
		<section class="section">
			<div class="container about-intro__grid">
				<div class="about-intro__copy reveal" data-reveal>
					<span class="eyebrow eyebrow--burgundy"><?php echo esc_html( $opts['about_story_eyebrow'] ); ?></span>
					<h2 class="section-heading">
						<?php echo wp_kses( tga_format_editorial_text( (string) $opts['about_story_heading'] ), array( 'em' => array() ) ); ?>
					</h2>
					<?php if ( ! empty( $opts['about_lead'] ) ) : ?>
						<p class="lead-copy"><?php echo esc_html( $opts['about_lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $opts['about_body'] ) ) : ?>
						<p class="body-copy"><?php echo esc_html( $opts['about_body'] ); ?></p>
					<?php endif; ?>
					<div class="about-mission-vision">
						<?php if ( ! empty( $opts['about_mission'] ) ) : ?>
							<div class="about-mission-vision__item">
								<h3><?php echo esc_html( $opts['about_mission_heading'] ); ?></h3>
								<p><?php echo esc_html( $opts['about_mission'] ); ?></p>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $opts['about_vision'] ) ) : ?>
							<div class="about-mission-vision__item">
								<h3><?php echo esc_html( $opts['about_vision_heading'] ); ?></h3>
								<p><?php echo esc_html( $opts['about_vision'] ); ?></p>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="entry-content"><?php the_content(); ?></div>
					<?php endif; ?>

					<?php if ( ! empty( $opts['about_page_metrics'] ) ) : ?>
						<div class="about-intro__metrics">
							<?php foreach ( (array) $opts['about_page_metrics'] as $metric ) : ?>
								<div>
									<strong><?php echo esc_html( $metric['value'] ?? '' ); ?></strong>
									<span><?php echo esc_html( $metric['label'] ?? '' ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="about-intro__media reveal reveal-delay-1" data-reveal>
					<div class="editorial-frame about-intro__frame">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $opts['about_caption'] ?: $brand_name ); ?>" />
					</div>
				</div>
			</div>
		</section>

		<section class="section section--champagne">
			<div class="container">
				<div class="reveal" data-reveal>
					<?php
					get_template_part(
						'parts/section-header',
						null,
						array(
							'eyebrow'     => $opts['about_philosophy_eyebrow'],
							'title'       => $opts['about_philosophy_heading'],
							'description' => $opts['about_philosophy_description'],
						)
					);
					?>
				</div>

				<div class="about-pillars">
					<?php foreach ( (array) $opts['philosophy_pillars'] as $idx => $pillar ) : ?>
						<div class="about-pillar-card reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
							<span class="about-pillar-card__num"><?php echo esc_html( $pillar['number'] ?? '' ); ?></span>
							<h3><?php echo esc_html( $pillar['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $pillar['description'] ?? '' ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="section">
			<div class="container">
				<div class="reveal" data-reveal>
					<?php
					get_template_part(
						'parts/section-header',
						null,
						array(
							'eyebrow'     => $opts['about_approach_eyebrow'],
							'title'       => $opts['about_approach_heading'],
							'description' => $opts['about_approach_description'],
						)
					);
					?>
				</div>

				<div class="approach-timeline">
					<?php foreach ( (array) $opts['planning_approach'] as $idx => $step ) : ?>
						<div class="approach-step reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
							<span class="approach-step__phase"><?php echo esc_html( $step['phase'] ?? '' ); ?></span>
							<div class="approach-step__content">
								<h3><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $step['detail'] ?? '' ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="about-footer-cta reveal" data-reveal>
					<div class="about-footer-cta__box">
						<div>
							<span class="eyebrow"><?php echo esc_html( $opts['about_next_step_eyebrow'] ); ?></span>
							<h3><?php echo esc_html( $opts['about_next_step_heading'] ); ?></h3>
						</div>
						<div class="about-footer-cta__actions">
							<a href="<?php echo esc_url( $exp_url ); ?>" class="btn btn--outline-light">
								<?php echo tga_icon( 'compass', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $opts['about_experience_cta_text'] ); ?></span>
							</a>
							<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn--light">
								<span><?php echo esc_html( $opts['about_contact_cta_text'] ); ?></span>
								<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<?php
endwhile;

get_footer();
