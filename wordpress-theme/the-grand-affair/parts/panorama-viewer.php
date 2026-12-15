<?php
/**
 * Interactive 360-Degree Three.js Panorama & Theme Experience Container.
 *
 * Driven automatically by WordPress-managed `tga_theme` CPT entries via
 * `tgaViewerConfig`. Renders the live interactive viewer shell and theme tabs.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$compact       = ! empty( $args['compact'] );
$show_picker   = array_key_exists( 'show_picker', $args ) ? (bool) $args['show_picker'] : true;
$initial_theme = sanitize_title( (string) ( $args['initial_theme'] ?? ( $_GET['theme'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$themes        = tga_get_themes();

if ( empty( $themes ) ) {
	echo '<div class="panorama360-error">' . esc_html__( 'Add active 360° Event Themes in WordPress Admin to display them here.', 'the-grand-affair' ) . '</div>';
	return;
}

$active_scene = $themes[0];
if ( '' !== $initial_theme ) {
	foreach ( $themes as $thm ) {
		if ( $thm['slug'] === $initial_theme ) {
			$active_scene = $thm;
			break;
		}
	}
}
$design_opts = tga_get_design_customization_options();
$brand_name  = strtoupper( (string) tga_get_option( 'brand_name', 'THE GRAND AFFAIR' ) );
?>
<div class="experience-viewer-wrap" data-tga-experience-wrapper data-initial-theme="<?php echo esc_attr( $active_scene['slug'] ); ?>">
	<?php if ( $show_picker ) : ?>
		<div class="experience-theme-picker" role="tablist" aria-label="<?php esc_attr_e( 'Choose a 360-degree theme', 'the-grand-affair' ); ?>">
			<?php foreach ( $themes as $idx => $thm ) : ?>
				<?php $is_active = ( $thm['slug'] === $active_scene['slug'] ); ?>
				<button
					type="button"
					role="tab"
					aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
					class="experience-theme-picker__button <?php echo $is_active ? 'is-active' : ''; ?>"
					data-tga-theme-select="<?php echo esc_attr( $thm['slug'] ); ?>"
				>
					<span class="experience-theme-picker__number"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
					<span><?php echo esc_html( $thm['title'] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<section
		class="panorama360-viewer <?php echo $compact ? 'panorama360-viewer--compact' : ''; ?>"
		data-tga-viewer
		data-compact="<?php echo $compact ? '1' : '0'; ?>"
		aria-label="<?php echo esc_attr( $active_scene['title'] . ' 360° preview' ); ?>"
	>
		<div class="panorama360-stage" data-tga-stage style="--lighting-preview-filter: brightness(0.94) sepia(0.18) saturate(1.05);">
			<div class="panorama360-webgl-host" data-tga-webgl-host></div>

			<div class="panorama360-hotspot-overlay" data-tga-hotspot-overlay role="group" aria-label="<?php esc_attr_e( 'Venue spatial hotspots', 'the-grand-affair' ); ?>"></div>

			<div class="panorama360-loading" data-tga-loading role="status" aria-live="polite">
				<div class="panorama360-loading__inner">
					<span class="panorama360-loading__spinner" aria-hidden="true"></span>
					<span class="panorama360-eyebrow"><?php esc_html_e( 'PREPARING 360° VENUE', 'the-grand-affair' ); ?></span>
					<p data-tga-loading-venue><?php echo esc_html( $active_scene['venue_name'] ); ?></p>
				</div>
			</div>

			<div class="panorama360-fallback" data-tga-fallback style="display:none;">
				<div class="panorama360-fallback__canvas" data-tga-fallback-canvas>
					<img src="" alt="" class="panorama360-fallback__image" data-tga-fallback-img draggable="false" style="display:none;" />
					<div class="panorama360-fallback__backdrop" data-tga-fallback-backdrop style="display:none;"></div>
				</div>
				<div class="panorama360-fallback__scrim" aria-hidden="true"></div>
				<div class="panorama360-fallback__pins" data-tga-fallback-pins></div>
				<div class="panorama360-fallback__notice">
					<span class="panorama360-fallback__pill">
						<?php echo tga_icon( 'compass', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Editorial Venue Preview', 'the-grand-affair' ); ?></span>
					</span>
				</div>
			</div>

			<div class="panorama360-topbar">
				<div>
					<span class="panorama360-eyebrow" data-tga-eyebrow><?php echo esc_html( $brand_name . ' · VENUE 360° PREVIEW' ); ?></span>
					<h3 data-tga-venue-title><?php echo esc_html( $active_scene['venue_name'] ); ?></h3>
				</div>

				<div class="panorama360-topbar__right">
					<div class="panorama360-compass" aria-label="<?php esc_attr_e( 'Compass heading', 'the-grand-affair' ); ?>">
						<?php echo tga_icon( 'compass', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span data-tga-heading>N · 165°</span>
					</div>
				</div>
			</div>

			<div class="panorama360-controls" aria-label="<?php esc_attr_e( 'Panorama controls', 'the-grand-affair' ); ?>">
				<span class="panorama360-zoom-readout" data-tga-zoom-readout aria-hidden="true">100%</span>
				<button type="button" data-tga-zoom-out aria-label="<?php esc_attr_e( 'Zoom out', 'the-grand-affair' ); ?>" title="<?php esc_attr_e( 'Zoom out', 'the-grand-affair' ); ?>">
					<?php echo tga_icon( 'minus', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="button" data-tga-zoom-in aria-label="<?php esc_attr_e( 'Zoom in', 'the-grand-affair' ); ?>" title="<?php esc_attr_e( 'Zoom in', 'the-grand-affair' ); ?>">
					<?php echo tga_icon( 'plus', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="button" data-tga-reset aria-label="<?php esc_attr_e( 'Reset view', 'the-grand-affair' ); ?>" title="<?php esc_attr_e( 'Reset view', 'the-grand-affair' ); ?>">
					<?php echo tga_icon( 'rotate', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="button" data-tga-fullscreen aria-label="<?php esc_attr_e( 'Toggle fullscreen', 'the-grand-affair' ); ?>" title="<?php esc_attr_e( 'Fullscreen', 'the-grand-affair' ); ?>">
					<?php echo tga_icon( 'expand', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>

			<div class="panorama360-hint" data-tga-hint>
				<?php esc_html_e( 'Drag to look 360° around · Scroll or pinch to zoom · Select a marker to explore', 'the-grand-affair' ); ?>
			</div>
		</div>

		<aside class="panorama360-inspector">
			<div class="panorama360-inspector__top">
				<div class="panorama360-inspector__detail">
					<span class="panorama360-inspector__eyebrow" data-tga-hs-type><?php esc_html_e( 'STAGE', 'the-grand-affair' ); ?></span>
					<h4 data-tga-hs-label><?php echo esc_html( $active_scene['hotspots'][0]['label'] ?? $active_scene['title'] ); ?></h4>
					<p data-tga-hs-summary><?php echo esc_html( $active_scene['hotspots'][0]['summary'] ?? $active_scene['experience_desc'] ); ?></p>
				</div>

				<div class="panorama360-inspector__markers" data-tga-marker-chips aria-label="<?php esc_attr_e( 'Venue detail markers', 'the-grand-affair' ); ?>"></div>
			</div>

			<div class="panorama360-design">
				<div class="panorama360-design__heading">
					<span class="panorama360-inspector__eyebrow"><?php esc_html_e( 'PERSONALISE THE DESIGN BRIEF', 'the-grand-affair' ); ?></span>
					<p><?php esc_html_e( 'Lighting adjusts the stage ambiance while decor focus smoothly turns the 360° camera toward its architectural marker. Share your customized brief directly to our consultation form.', 'the-grand-affair' ); ?></p>
				</div>

				<div class="panorama360-design__fields">
					<label>
						<?php esc_html_e( 'Flower palette', 'the-grand-affair' ); ?>
						<select data-tga-flower-select>
							<?php foreach ( $design_opts['flowerColors'] as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['value'] ); ?>"><?php echo esc_html( $opt['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label>
						<?php esc_html_e( 'Lighting mood', 'the-grand-affair' ); ?>
						<select data-tga-lighting-select>
							<?php foreach ( $design_opts['lighting'] as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['value'] ); ?>"><?php echo esc_html( $opt['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label>
						<?php esc_html_e( 'Decor focus', 'the-grand-affair' ); ?>
						<select data-tga-decor-select>
							<?php foreach ( $design_opts['decor'] as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['value'] ); ?>"><?php echo esc_html( $opt['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>

				<a href="<?php echo esc_url( tga_get_template_page_url( 'templates/template-contact.php', 'contact' ) ); ?>" class="panorama360-design__link" data-tga-share-brief>
					<span><?php esc_html_e( 'Share this design brief', 'the-grand-affair' ); ?></span>
					<?php echo tga_icon( 'arrow-up-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</aside>
	</section>

	<p class="experience-asset-note" data-tga-scene-note><?php echo esc_html( $active_scene['experience_desc'] ); ?></p>
</div>
