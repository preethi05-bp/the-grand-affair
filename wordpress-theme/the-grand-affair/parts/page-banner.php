<?php
/**
 * Reusable Editorial Page Banner Partial.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow     = $args['eyebrow'] ?? '';
$title       = $args['title'] ?? get_the_title();
$italic_word = $args['italic_word'] ?? '';
$description = $args['description'] ?? '';
$dark        = ! empty( $args['dark'] );
?>
<section class="page-banner <?php echo $dark ? 'experience-banner' : ''; ?>">
	<div class="container page-banner__inner">
		<?php if ( '' !== $eyebrow ) : ?>
			<span class="eyebrow <?php echo $dark ? '' : 'eyebrow--burgundy'; ?>"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<h1 class="display-title">
			<?php echo wp_kses( tga_format_editorial_text( (string) $title, (string) $italic_word ), array( 'em' => array() ) ); ?>
		</h1>
		<?php if ( '' !== $description ) : ?>
			<p class="lead-copy"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>
</section>
