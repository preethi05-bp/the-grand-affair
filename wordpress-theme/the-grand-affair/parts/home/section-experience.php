<?php
/**
 * Homepage Section 5: Interactive 360° Studio Experience.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts    = tga_get_options();
$exp_url = tga_get_template_page_url( 'templates/template-experience.php', 'experience' );
?>
<section class="section section--burgundy home-experience">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'dark'         => true,
					'eyebrow'      => $opts['exp_eyebrow'],
					'title'        => $opts['exp_heading'],
					'italic_word'  => $opts['exp_italic_word'],
					'description'  => $opts['exp_description'],
					'action_url'   => $exp_url,
					'action_label' => $opts['exp_cta_text'] ?: __( 'Open 360° Studio Architecture', 'the-grand-affair' ),
					'action_icon'  => 'compass',
				)
			);
			?>
		</div>

		<div class="reveal reveal-delay-1" data-reveal>
			<?php get_template_part( 'parts/panorama-viewer', null, array( 'compact' => true ) ); ?>
		</div>
	</div>
</section>
