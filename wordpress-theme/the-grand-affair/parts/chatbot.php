<?php
/**
 * Luxury Celebration Concierge Chatbot Component.
 *
 * Reproduces THE GRAND AFFAIR React concierge launcher, header, welcome card,
 * clickable suggested inquiry chips, and message viewport while reading UI
 * customization safely from theme options.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! tga_get_option( 'chatbot_enabled', true ) ) {
	return;
}

$opts             = tga_get_options();
$brand_name       = $opts['brand_name'] ?: get_bloginfo( 'name' );
$wordmark         = ! empty( $opts['chatbot_wordmark'] ) ? $opts['chatbot_wordmark'] : $brand_name;
$subtitle         = $opts['chatbot_subtitle'] ?: __( 'Your Celebration Concierge', 'the-grand-affair' );
$tooltip          = $opts['chatbot_tooltip'] ?: __( 'Chat with our concierge', 'the-grand-affair' );
$welcome_title    = str_replace( '{brand}', $brand_name, (string) ( $opts['chatbot_welcome_title'] ?: __( 'Welcome to The Grand Affair', 'the-grand-affair' ) ) );
$welcome_subtitle = $opts['chatbot_welcome_subtitle'] ?: __( 'Every celebration deserves a masterpiece. How may we help you plan yours?', 'the-grand-affair' );
$placeholder      = $opts['chatbot_input_placeholder'] ?: __( 'Ask us about your celebration...', 'the-grand-affair' );
$prompts_label    = $opts['chatbot_prompts_label'] ?: __( 'Suggested Inquiries', 'the-grand-affair' );
$prompts          = array_values( array_filter( array_map( 'strval', (array) ( $opts['chatbot_prompts'] ?? array() ) ) ) );
?>
<div class="tga-chatbot-root" id="tga-chatbot-root" data-tga-chatbot>
	<section
		class="tga-chat-window"
		id="tga-chat-window"
		role="dialog"
		aria-modal="false"
		aria-label="<?php echo esc_attr( sprintf( '%s %s', $wordmark, __( 'Celebration Concierge', 'the-grand-affair' ) ) ); ?>"
		aria-hidden="true"
		data-tga-chat-window
	>
		<!-- Deep Espresso Header -->
		<header class="tga-chat-header" data-tga-chat-header>
			<div class="tga-chat-header__brand">
				<span class="tga-chat-header__wordmark"><?php echo esc_html( $wordmark ); ?></span>
				<span class="tga-chat-header__divider" aria-hidden="true"></span>
				<p class="tga-chat-header__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			</div>

			<div class="tga-chat-header__controls">
				<button
					type="button"
					class="tga-chat-ctrl-btn"
					data-tga-chat-minimize
					aria-label="<?php esc_attr_e( 'Minimize concierge window', 'the-grand-affair' ); ?>"
					title="<?php esc_attr_e( 'Minimize', 'the-grand-affair' ); ?>"
				>
					<span class="tga-chat-icon-min"><?php echo tga_icon( 'minus', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="tga-chat-icon-max" style="display:none;"><?php echo tga_icon( 'maximize-2', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>

				<button
					type="button"
					class="tga-chat-ctrl-btn"
					data-tga-chat-close
					aria-label="<?php esc_attr_e( 'Close concierge window', 'the-grand-affair' ); ?>"
					title="<?php esc_attr_e( 'Close', 'the-grand-affair' ); ?>"
				>
					<?php echo tga_icon( 'close', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</header>

		<!-- Ivory Conversation Body & Input Bar -->
		<div class="tga-chat-viewport">
			<div class="tga-chat-layout">
				<div class="tga-chat-body" data-tga-chat-body>
					<div class="tga-chat-messages-list" data-tga-chat-messages aria-live="polite">
						<article class="tga-chat-message tga-chat-message--bot tga-chat-message--welcome" data-tga-welcome="true">
							<div class="tga-chat-markdown">
								<p><strong><?php echo esc_html( $welcome_title ); ?></strong></p>
								<p><?php echo esc_html( $welcome_subtitle ); ?></p>
							</div>
						</article>
					</div>

					<?php if ( ! empty( $prompts ) ) : ?>
						<div class="tga-chat-prompts" role="group" aria-label="<?php esc_attr_e( 'Suggested concierge topics', 'the-grand-affair' ); ?>" data-tga-chat-prompts>
							<span class="tga-chat-prompts__label"><?php echo esc_html( $prompts_label ); ?></span>
							<div class="tga-chat-prompts__list">
								<?php foreach ( $prompts as $prompt ) : ?>
									<button
										type="button"
										class="tga-chat-prompt-chip"
										data-tga-chat-prompt="<?php echo esc_attr( $prompt ); ?>"
									>
										<?php echo esc_html( $prompt ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<footer class="tga-chat-footer">
					<form class="tga-chat-inputs" data-tga-chat-form>
						<textarea
							rows="1"
							class="tga-chat-textarea"
							placeholder="<?php echo esc_attr( $placeholder ); ?>"
							aria-label="<?php echo esc_attr( $placeholder ); ?>"
							data-tga-chat-input
						></textarea>
						<button
							type="submit"
							class="tga-chat-send-btn"
							disabled
							aria-label="<?php esc_attr_e( 'Send message', 'the-grand-affair' ); ?>"
							data-tga-chat-send
						>
							<?php echo tga_icon( 'send-horizontal', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</form>
				</footer>
			</div>
		</div>
	</section>

	<!-- Champagne-Gold Circular Floating Launcher -->
	<div class="tga-launcher-wrap" data-tga-launcher-wrap>
		<span class="tga-launcher-tooltip" role="tooltip"><?php echo esc_html( $tooltip ); ?></span>
		<button
			type="button"
			class="tga-launcher-btn"
			data-tga-chat-open
			aria-label="<?php echo esc_attr( $tooltip ); ?>"
		>
			<span class="tga-launcher-btn__ring" aria-hidden="true"></span>
			<?php echo tga_icon( 'message-square', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>
</div>
