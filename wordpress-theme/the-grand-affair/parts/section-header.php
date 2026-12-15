<?php
/**
 * Reusable Editorial Section Header Partial.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow      = $args['eyebrow'] ?? '';
$title        = $args['title'] ?? '';
$italic_word  = $args['italic_word'] ?? '';
$description  = $args['description'] ?? '';
$align        = $args['align'] ?? 'left';
$dark         = ! empty( $args['dark'] );
$action_url   = $args['action_url'] ?? '';
$action_label = $args['action_label'] ?? '';
$action_icon  = $args['action_icon'] ?? 'arrow-right';
?>
<div class="section-header section-header--<?php echo esc_attr( $align ); ?> <?php echo $dark ? 'section-header--dark' : ''; ?>">
	<div class="section-header__copy">
		<?php if ( '' !== $eyebrow ) : ?>
			<span class="eyebrow <?php echo $dark ? '' : 'eyebrow--burgundy'; ?>"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="section-heading">
				<?php echo wp_kses( tga_format_editorial_text( (string) $title, (string) $italic_word ), array( 'em' => array() ) ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( '' !== $description ) : ?>
			<p class="lead-copy section-header__desc"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( '' !== $action_url && '' !== $action_label ) : ?>
		<div class="section-header__action">
			<a href="<?php echo esc_url( $action_url ); ?>" class="btn <?php echo $dark ? 'btn--outline-light' : 'btn--outline'; ?>">
				<?php if ( 'compass' === $action_icon ) : ?>
					<?php echo tga_icon( 'compass', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $action_label ); ?></span>
				<?php else : ?>
					<span><?php echo esc_html( $action_label ); ?></span>
					<?php echo tga_icon( $action_icon, 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
			</a>
		</div>
	<?php endif; ?>
</div>
