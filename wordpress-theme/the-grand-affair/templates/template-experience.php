<?php
/**
 * Template Name: Signature 360° Experience Studio
 *
 * Full immersive Three.js WebGL Equirectangular Panorama Studio populated
 * automatically by active `tga_theme` records managed in WordPress Admin.
 *
 * @package TheGrandAffair
 */

get_header();

$contact_url = add_query_arg( 'event', 'Weddings', tga_get_template_page_url( 'templates/template-contact.php', 'contact' ) );

while ( have_posts() ) :
	the_post();
	get_template_part(
		'parts/page-banner',
		null,
		array(
			'dark'        => true,
			'eyebrow'     => __( 'Signature 360° Venue Previews', 'the-grand-affair' ),
			'title'       => __( 'Step inside the celebration, *before it begins*.', 'the-grand-affair' ),
			'description' => has_excerpt() ? get_the_excerpt() : __( 'Explore our curated venue worlds in full 360° panorama—drag to orbit every sightline, switch architectural hotspots, and customize atmosphere settings.', 'the-grand-affair' ),
		)
	);
	?>
	<div class="experience-page">
		<section class="section section--burgundy">
			<div class="container">
				<div class="reveal" data-reveal>
					<?php
					get_template_part(
						'parts/section-header',
						null,
						array(
							'dark'        => true,
							'eyebrow'     => __( 'Interactive Venue Explorer', 'the-grand-affair' ),
							'title'       => __( 'Find the atmosphere that *feels like yours*', 'the-grand-affair' ),
							'description' => __( 'Choose a theme, drag to look around its venue in every direction, and select markers to inspect its layout and design details.', 'the-grand-affair' ),
						)
					);
					?>
				</div>

				<?php get_template_part( 'parts/panorama-viewer', null, array( 'compact' => false ) ); ?>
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
							'eyebrow'      => __( 'Designed to be explored', 'the-grand-affair' ),
							'title'        => __( 'Every detail has *a place*', 'the-grand-affair' ),
							'description'  => __( 'Built on pure WebGL equirectangular sphere architecture synchronized dynamically with your managed WordPress event themes.', 'the-grand-affair' ),
							'action_url'   => $contact_url,
							'action_label' => __( 'Plan Your Celebration', 'the-grand-affair' ),
						)
					);
					?>
				</div>

				<div class="experience-pillars">
					<div class="experience-pillar reveal reveal-delay-1" data-reveal>
						<div class="experience-pillar__icon"><?php echo tga_icon( 'compass', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3><?php esc_html_e( '360° Spatial Panoramas', 'the-grand-affair' ); ?></h3>
						<p><?php esc_html_e( 'Explore high-resolution equirectangular venue environments uploaded directly through WordPress Media Library.', 'the-grand-affair' ); ?></p>
					</div>
					<div class="experience-pillar reveal reveal-delay-2" data-reveal>
						<div class="experience-pillar__icon"><?php echo tga_icon( 'eye', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3><?php esc_html_e( 'Interactive Venue Hotspots', 'the-grand-affair' ); ?></h3>
						<p><?php esc_html_e( 'Select stage, entrance, seating, dining, lighting, and floral markers to pivot smoothly to each architectural focal point.', 'the-grand-affair' ); ?></p>
					</div>
					<div class="experience-pillar reveal reveal-delay-1" data-reveal>
						<div class="experience-pillar__icon"><?php echo tga_icon( 'box', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3><?php esc_html_e( 'Client-Managed Themes', 'the-grand-affair' ); ?></h3>
						<p><?php esc_html_e( 'Add, reorder, disable, or replace entire themes and panoramic captures from WordPress Admin without writing code.', 'the-grand-affair' ); ?></p>
					</div>
					<div class="experience-pillar reveal reveal-delay-2" data-reveal>
						<div class="experience-pillar__icon"><?php echo tga_icon( 'sparkles', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3><?php esc_html_e( 'Brief Transfer to Enquiry', 'the-grand-affair' ); ?></h3>
						<p><?php esc_html_e( 'Pre-select floral palette, lighting mood, and decor focus directly in the viewer and carry them into your consultation dossier.', 'the-grand-affair' ); ?></p>
					</div>
				</div>
			</div>
		</section>

		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<section class="section section--ivory-soft">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
