<?php
/**
 * Editorial 404 Not Found Template.
 *
 * @package TheGrandAffair
 */

get_header();

get_template_part(
	'parts/page-banner',
	null,
	array(
		'eyebrow'     => '404',
		'title'       => __( 'This page could not be *found*.', 'the-grand-affair' ),
		'description' => __( 'Return to the homepage or explore our signature themes and planning ateliers.', 'the-grand-affair' ),
	)
);
?>
<section class="section">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
			<span><?php esc_html_e( 'Return Home', 'the-grand-affair' ); ?></span>
			<?php echo tga_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</section>
<?php
get_footer();
