<?php
/**
 * Homepage Section 7: Editorial Testimonials.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = (array) tga_get_option( 'testimonials', array() );
if ( empty( $testimonials ) ) {
	return;
}
?>
<section class="section home-testimonials">
	<div class="container">
		<div class="testimonials-grid">
			<?php foreach ( $testimonials as $idx => $item ) : ?>
				<div class="testimonial-block reveal reveal-delay-<?php echo (int) ( ( $idx % 2 ) + 1 ); ?>" data-reveal>
					<span class="testimonial-block__mark" aria-hidden="true">“</span>
					<blockquote><?php echo esc_html( $item['quote'] ?? '' ); ?></blockquote>
					<footer>
						<?php if ( ! empty( $item['author'] ) ) : ?>
							<strong><?php echo esc_html( $item['author'] ); ?></strong>
						<?php endif; ?>
						<?php if ( ! empty( $item['event'] ) ) : ?>
							<span><?php echo esc_html( $item['event'] ); ?></span>
						<?php endif; ?>
					</footer>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
