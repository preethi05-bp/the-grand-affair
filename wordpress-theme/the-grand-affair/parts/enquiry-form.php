<?php
/**
 * Customizable Private Enquiry Form Partial.
 *
 * Pre-fills selections cleanly from URL parameters (`?event=`, `?package=`,
 * `?theme=`, `?flowers=`, `?lighting=`, `?decor=`) and renders dynamic dropdowns
 * synced to WordPress Services, Packages, and 360° Themes CPTs.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = tga_get_options();
$fields_cfg = $opts['enquiry_fields_config'];
$services   = tga_get_services();
$packages   = tga_get_packages();
$themes     = tga_get_themes();
$custom     = tga_get_design_customization_options();

// Read URL pre-fills safely.
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$pre_event    = sanitize_text_field( wp_unslash( $_GET['event'] ?? '' ) );
$pre_package  = sanitize_text_field( wp_unslash( $_GET['package'] ?? '' ) );
$pre_theme    = sanitize_text_field( wp_unslash( $_GET['theme'] ?? '' ) );
$pre_flowers  = sanitize_text_field( wp_unslash( $_GET['flowers'] ?? '' ) );
$pre_lighting = sanitize_text_field( wp_unslash( $_GET['lighting'] ?? '' ) );
$pre_decor    = sanitize_text_field( wp_unslash( $_GET['decor'] ?? '' ) );
// phpcs:enable WordPress.Security.NonceVerification.Recommended
?>
<div class="tga-enquiry-wrap" data-tga-enquiry-wrap>
	<form class="enquiry-form" data-tga-enquiry-form novalidate>
		<div class="enquiry-form__grid">
			<?php if ( ! empty( $fields_cfg['full_name']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['full_name']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_fullName"><?php echo esc_html( $fields_cfg['full_name']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<input id="tga_fullName" name="full_name" type="text" <?php echo $req ? 'required' : ''; ?> placeholder="<?php esc_attr_e( 'e.g., Eleanor & Henri Laurent', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['email']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['email']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_email"><?php echo esc_html( $fields_cfg['email']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<input id="tga_email" name="email" type="email" <?php echo $req ? 'required' : ''; ?> placeholder="<?php esc_attr_e( 'client@example.com', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['phone']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['phone']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_phone"><?php echo esc_html( $fields_cfg['phone']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<input id="tga_phone" name="phone" type="tel" <?php echo $req ? 'required' : ''; ?> placeholder="+1 (212) 555-0148" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['event_type']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['event_type']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_eventType"><?php echo esc_html( $fields_cfg['event_type']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<select id="tga_eventType" name="event_type" <?php echo $req ? 'required' : ''; ?>>
						<?php foreach ( $services as $svc ) : ?>
							<?php $sel = ( '' !== $pre_event && strcasecmp( $pre_event, $svc['title'] ) === 0 ); ?>
							<option value="<?php echo esc_attr( $svc['title'] ); ?>" <?php selected( $sel ); ?>><?php echo esc_html( $svc['title'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['selected_package']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['selected_package']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_selectedPackage"><?php echo esc_html( $fields_cfg['selected_package']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<select id="tga_selectedPackage" name="selected_package" <?php echo $req ? 'required' : ''; ?>>
						<option value=""><?php esc_html_e( 'Advise Me During Consultation', 'the-grand-affair' ); ?></option>
						<?php foreach ( $packages as $pkg ) : ?>
							<?php $sel = ( '' !== $pre_package && strcasecmp( $pre_package, $pkg['title'] ) === 0 ); ?>
							<option value="<?php echo esc_attr( $pkg['title'] ); ?>" <?php selected( $sel ); ?>>
								<?php echo esc_html( $pkg['title'] . ( $pkg['price'] ? ' (' . $pkg['price'] . ')' : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['preferred_theme']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['preferred_theme']['required'] ); ?>
				<div class="enquiry-field">
					<label for="tga_preferredTheme"><?php echo esc_html( $fields_cfg['preferred_theme']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<select id="tga_preferredTheme" name="preferred_theme" <?php echo $req ? 'required' : ''; ?>>
						<option value=""><?php esc_html_e( 'Open to Bespoke Direction', 'the-grand-affair' ); ?></option>
						<?php foreach ( $themes as $thm ) : ?>
							<?php $sel = ( '' !== $pre_theme && ( strcasecmp( $pre_theme, $thm['title'] ) === 0 || strcasecmp( $pre_theme, $thm['slug'] ) === 0 ) ); ?>
							<option value="<?php echo esc_attr( $thm['title'] ); ?>" <?php selected( $sel ); ?>><?php echo esc_html( $thm['title'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['flower_color']['enabled'] ) ) : ?>
				<div class="enquiry-field">
					<label for="tga_flowerColor"><?php echo esc_html( $fields_cfg['flower_color']['label'] ); ?></label>
					<select id="tga_flowerColor" name="flower_color">
						<option value=""><?php esc_html_e( "Open to Planner's Direction", 'the-grand-affair' ); ?></option>
						<?php foreach ( $custom['flowerColors'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt['value'] ); ?>" <?php selected( $pre_flowers, $opt['value'] ); ?>><?php echo esc_html( $opt['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['lighting']['enabled'] ) ) : ?>
				<div class="enquiry-field">
					<label for="tga_lighting"><?php echo esc_html( $fields_cfg['lighting']['label'] ); ?></label>
					<select id="tga_lighting" name="lighting">
						<option value=""><?php esc_html_e( "Open to Planner's Direction", 'the-grand-affair' ); ?></option>
						<?php foreach ( $custom['lighting'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt['value'] ); ?>" <?php selected( $pre_lighting, $opt['value'] ); ?>><?php echo esc_html( $opt['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['decor']['enabled'] ) ) : ?>
				<div class="enquiry-field enquiry-field--full">
					<label for="tga_decor"><?php echo esc_html( $fields_cfg['decor']['label'] ); ?></label>
					<select id="tga_decor" name="decor">
						<option value=""><?php esc_html_e( "Open to Planner's Direction", 'the-grand-affair' ); ?></option>
						<?php foreach ( $custom['decor'] as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt['value'] ); ?>" <?php selected( $pre_decor, $opt['value'] ); ?>><?php echo esc_html( $opt['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['event_date']['enabled'] ) ) : ?>
				<div class="enquiry-field">
					<label for="tga_eventDate"><?php echo esc_html( $fields_cfg['event_date']['label'] ); ?></label>
					<input id="tga_eventDate" name="event_date" type="text" placeholder="<?php esc_attr_e( 'e.g., September 2027', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['location']['enabled'] ) ) : ?>
				<div class="enquiry-field">
					<label for="tga_location"><?php echo esc_html( $fields_cfg['location']['label'] ); ?></label>
					<input id="tga_location" name="location" type="text" placeholder="<?php esc_attr_e( 'e.g., Lake Como, Paris, or New York', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['guest_count']['enabled'] ) ) : ?>
				<div class="enquiry-field <?php echo empty( $fields_cfg['budget']['enabled'] ) ? 'enquiry-field--full' : ''; ?>">
					<label for="tga_guestCount"><?php echo esc_html( $fields_cfg['guest_count']['label'] ); ?></label>
					<input id="tga_guestCount" name="guest_count" type="text" placeholder="<?php esc_attr_e( 'e.g., 140 seated guests', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['budget']['enabled'] ) ) : ?>
				<div class="enquiry-field">
					<label for="tga_budget"><?php echo esc_html( $fields_cfg['budget']['label'] ); ?></label>
					<input id="tga_budget" name="budget" type="text" placeholder="<?php esc_attr_e( 'e.g., $60,000 – $120,000', 'the-grand-affair' ); ?>" />
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $fields_cfg['vision']['enabled'] ) ) : ?>
				<?php $req = ! empty( $fields_cfg['vision']['required'] ); ?>
				<div class="enquiry-field enquiry-field--full">
					<label for="tga_vision"><?php echo esc_html( $fields_cfg['vision']['label'] . ( $req ? ' *' : '' ) ); ?></label>
					<textarea id="tga_vision" name="vision" rows="4" <?php echo $req ? 'required' : ''; ?> placeholder="<?php esc_attr_e( 'Share the atmosphere, architectural setting, multi-day rhythm, or inspirations you envision for your celebration...', 'the-grand-affair' ); ?>"></textarea>
				</div>
			<?php endif; ?>
		</div>

		<p class="enquiry-form__error" data-tga-enquiry-error role="alert" aria-live="assertive" style="display:none;"></p>

		<div class="enquiry-form__footer">
			<p class="enquiry-form__note"><?php echo esc_html( $opts['enquiry_privacy_note'] ); ?></p>
			<button type="submit" class="btn btn--primary" data-tga-submit-btn>
				<span data-tga-submit-text><?php echo esc_html( $opts['enquiry_submit_text'] ?: __( 'Submit Private Inquiry', 'the-grand-affair' ) ); ?></span>
				<?php echo tga_icon( 'send', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</form>

	<div class="enquiry-confirmation" data-tga-enquiry-confirmation role="status" aria-live="polite" style="display:none;">
		<div class="enquiry-confirmation__badge">
			<?php echo tga_icon( 'check', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<span class="eyebrow eyebrow--burgundy"><?php esc_html_e( 'Dossier Received', 'the-grand-affair' ); ?></span>
		<h3 class="enquiry-confirmation__title" data-tga-confirm-title></h3>
		<p class="body-copy" data-tga-confirm-copy></p>
		<div class="enquiry-confirmation__summary" data-tga-confirm-summary></div>
		<button type="button" class="btn btn--outline" data-tga-enquiry-reset>
			<?php esc_html_e( 'Submit Another Inquiry', 'the-grand-affair' ); ?>
		</button>
	</div>
</div>
