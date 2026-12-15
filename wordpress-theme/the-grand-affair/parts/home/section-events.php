<?php
/**
 * Homepage Section 3: Services & Celebrations Portfolio.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = tga_get_options();
$services   = tga_get_services();
if ( empty( $services ) ) {
	return;
}

$events_url = tga_get_template_page_url( 'templates/template-services.php', 'events' );
$lead       = $services[0];
$rest       = array_slice( $services, 1 );
?>
<section class="section section--champagne home-events">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'eyebrow'      => $opts['events_eyebrow'],
					'title'        => $opts['events_heading'],
					'italic_word'  => $opts['events_italic_word'],
					'description'  => $opts['events_description'],
					'action_url'   => $events_url,
					'action_label' => $opts['events_cta_text'] ?: __( 'View All Celebrations', 'the-grand-affair' ),
				)
			);
			?>
		</div>

		<div class="home-events__layout">
			<div class="event-feature reveal" data-reveal>
				<a href="<?php echo esc_url( $events_url . '#' . $lead['slug'] ); ?>" class="event-feature__link">
					<?php if ( ! empty( $lead['image_url'] ) ) : ?>
						<div class="editorial-frame event-feature__img">
							<img src="<?php echo esc_url( $lead['image_url'] ); ?>" alt="<?php echo esc_attr( $lead['image_alt'] ); ?>" loading="lazy" />
						</div>
					<?php endif; ?>
					<div class="event-feature__body">
						<div class="event-feature__meta">
							<span><?php echo esc_html( $lead['number'] ); ?></span>
							<span><?php echo esc_html( $lead['price'] ); ?></span>
						</div>
						<h3><?php echo esc_html( $lead['title'] ); ?></h3>
						<?php if ( ! empty( $lead['subtitle'] ) ) : ?>
							<p class="event-feature__sub"><?php echo esc_html( $lead['subtitle'] ); ?></p>
						<?php endif; ?>
						<p class="body-copy"><?php echo esc_html( $lead['content'] ); ?></p>
						<span class="btn--ghost-gold event-feature__more">
							<span><?php echo esc_html( sprintf( __( 'Explore %s', 'the-grand-affair' ), $lead['title'] ) ); ?></span>
							<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
				</a>
			</div>

			<?php if ( ! empty( $rest ) ) : ?>
				<div class="home-events__list">
					<?php foreach ( $rest as $idx => $event ) : ?>
						<div class="reveal reveal-delay-<?php echo (int) ( ( $idx % 3 ) + 1 ); ?>" data-reveal>
							<a href="<?php echo esc_url( $events_url . '#' . $event['slug'] ); ?>" class="event-row">
								<div class="editorial-frame event-row__thumb">
									<?php if ( ! empty( $event['image_url'] ) ) : ?>
										<img src="<?php echo esc_url( $event['image_url'] ); ?>" alt="<?php echo esc_attr( $event['image_alt'] ); ?>" loading="lazy" />
									<?php endif; ?>
								</div>
								<div class="event-row__content">
									<div class="event-row__top">
										<span class="event-row__num"><?php echo esc_html( $event['number'] ); ?></span>
										<span class="event-row__guests"><?php echo esc_html( $event['price'] ); ?></span>
									</div>
									<h3><?php echo esc_html( $event['title'] ); ?></h3>
									<p><?php echo esc_html( $event['subtitle'] ); ?></p>
								</div>
								<span class="event-row__arrow" aria-hidden="true">
									<?php echo tga_icon( 'arrow-up-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
