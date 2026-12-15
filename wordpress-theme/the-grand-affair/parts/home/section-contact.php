<?php
/**
 * Homepage Section: Contact Invitation.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts        = tga_get_options();
$contact_url = ! empty( $opts['contact_cta_url'] ) ? $opts['contact_cta_url'] : tga_get_template_page_url( 'templates/template-contact.php', 'contact' );
?>
<section class="section section--burgundy home-contact">
	<div class="container">
		<div class="reveal" data-reveal>
			<?php
			get_template_part(
				'parts/section-header',
				null,
				array(
					'align'        => 'center',
					'dark'         => true,
					'eyebrow'      => $opts['contact_cta_eyebrow'],
					'title'        => $opts['contact_cta_heading'],
					'description'  => $opts['contact_cta_description'],
					'action_url'   => $contact_url,
					'action_label' => $opts['contact_cta_text'],
					'action_icon'  => 'arrow-up-right',
				)
			);
			?>
		</div>
	</div>
</section>
