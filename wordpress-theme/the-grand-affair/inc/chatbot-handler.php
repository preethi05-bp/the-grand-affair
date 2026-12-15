<?php
/**
 * Secure Server-Side Proxy for the Luxury Celebration Concierge Chatbot.
 *
 * Proxies frontend concierge messages and session history requests to the
 * configured n8n Chat Trigger webhook via WordPress AJAX (`admin-ajax.php`)
 * so private webhook URLs, tokens, and workflow endpoints never appear in
 * public HTML, JavaScript, or client browser payloads.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_tga_chatbot', 'tga_handle_ajax_chatbot' );
add_action( 'wp_ajax_nopriv_tga_chatbot', 'tga_handle_ajax_chatbot' );

/**
 * Resolve private n8n Chat Trigger webhook URL strictly on the server.
 *
 * Checks `wp-config.php` constant `TGA_N8N_CHAT_URL`, server environment variables,
 * and finally the admin-configured Atelier Studio option. Never exposes the value
 * to public visitors.
 *
 * @return string Valid HTTP/HTTPS webhook URL, or empty string if unconfigured.
 */
function tga_get_chatbot_webhook_url(): string {
	$candidates = array();

	if ( defined( 'TGA_N8N_CHAT_URL' ) && is_string( TGA_N8N_CHAT_URL ) ) {
		$candidates[] = TGA_N8N_CHAT_URL;
	}

	foreach ( array( 'TGA_N8N_CHAT_URL', 'VITE_N8N_CHAT_URL' ) as $env_key ) {
		$env_val = getenv( $env_key );
		if ( is_string( $env_val ) && '' !== trim( $env_val ) ) {
			$candidates[] = $env_val;
		}
	}

	$saved = tga_get_option( 'chatbot_webhook_url', '' );
	if ( is_string( $saved ) && '' !== trim( $saved ) ) {
		$candidates[] = $saved;
	}

	foreach ( $candidates as $raw_url ) {
		$clean = esc_url_raw( trim( (string) $raw_url ), array( 'http', 'https' ) );
		if ( '' !== $clean && preg_match( '#^https?://#i', $clean ) ) {
			return $clean;
		}
	}

	return '';
}

/**
 * Determine whether a concierge webhook URL is configured on the server.
 *
 * @return bool
 */
function tga_is_chatbot_webhook_configured(): bool {
	return '' !== tga_get_chatbot_webhook_url();
}

/**
 * Extract readable assistant text from n8n Chat Trigger JSON or plain responses.
 *
 * Mirrors `@n8n/chat`'s payload resolution (`output`, `text`, `message`, nested text).
 *
 * @param mixed  $decoded  Decoded JSON value or null.
 * @param string $raw_body Raw HTTP response body.
 * @return string
 */
function tga_extract_chatbot_reply_text( $decoded, string $raw_body ): string {
	if ( is_array( $decoded ) ) {
		// Handle wrapped list responses from custom n8n Respond to Webhook nodes.
		if ( isset( $decoded[0] ) && is_array( $decoded[0] ) ) {
			$decoded = $decoded[0];
		}

		foreach ( array( 'output', 'text', 'message', 'reply', 'response' ) as $key ) {
			if ( ! array_key_exists( $key, $decoded ) ) {
				continue;
			}
			$val = $decoded[ $key ];
			if ( is_string( $val ) && '' !== trim( $val ) ) {
				return trim( $val );
			}
			if ( is_array( $val ) && isset( $val['type'], $val['text'] ) && 'text' === $val['type'] ) {
				return trim( (string) $val['text'] );
			}
		}
	}

	$trimmed = trim( $raw_body );
	if ( '' !== $trimmed && '<' !== substr( $trimmed, 0, 1 ) ) {
		return $trimmed;
	}

	return '';
}

/**
 * Handle WordPress AJAX requests from the floating Celebration Concierge widget.
 */
function tga_handle_ajax_chatbot(): void {
	if ( ! check_ajax_referer( 'tga_chatbot_message', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Your concierge session expired. Please refresh the page and try again.', 'the-grand-affair' ),
			),
			403
		);
	}

	if ( ! tga_get_option( 'chatbot_enabled', true ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'The digital concierge is currently unavailable.', 'the-grand-affair' ),
			),
			403
		);
	}

	// Rate limit concierge calls per hashed visitor IP (60 requests / hour).
	$ip_hash  = function_exists( 'tga_get_client_ip_hash' ) ? tga_get_client_ip_hash() : md5( 'anon' );
	$rate_key = 'tga_chat_rate_' . $ip_hash;
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 60 ) {
		wp_send_json_error(
			array(
				'message' => __( 'Too many concierge messages were sent recently. Please pause briefly before writing again.', 'the-grand-affair' ),
			),
			429
		);
	}

	$chat_action = sanitize_text_field( wp_unslash( $_POST['chatAction'] ?? 'sendMessage' ) );
	if ( ! in_array( $chat_action, array( 'loadPreviousSession', 'sendMessage' ), true ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Unsupported concierge action.', 'the-grand-affair' ),
			),
			400
		);
	}

	$session_id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) wp_unslash( $_POST['sessionId'] ?? '' ) );
	$session_id = substr( (string) $session_id, 0, 64 );
	if ( '' === $session_id ) {
		wp_send_json_error(
			array(
				'message' => __( 'Missing concierge session identifier.', 'the-grand-affair' ),
			),
			400
		);
	}

	$chat_input = '';
	if ( 'sendMessage' === $chat_action ) {
		$chat_input = trim( sanitize_textarea_field( wp_unslash( $_POST['chatInput'] ?? '' ) ) );
		if ( '' === $chat_input ) {
			wp_send_json_error(
				array(
					'message' => __( 'Please enter a message for our concierge.', 'the-grand-affair' ),
				),
				400
			);
		}
		if ( function_exists( 'mb_substr' ) ) {
			$chat_input = mb_substr( $chat_input, 0, 2000 );
		} else {
			$chat_input = substr( $chat_input, 0, 2000 );
		}
	}

	$webhook_url = tga_get_chatbot_webhook_url();
	if ( '' === $webhook_url ) {
		if ( 'loadPreviousSession' === $chat_action ) {
			wp_send_json_success(
				array(
					'configured' => false,
					'messages'   => array(),
				)
			);
		}

		wp_send_json_error(
			array(
				'configured' => false,
				'message'    => __( 'Our live digital concierge is not connected yet. Please reach us directly through our Contact page and our directors will assist you personally.', 'the-grand-affair' ),
			),
			503
		);
	}

	$payload = array(
		'action'    => $chat_action,
		'sessionId' => $session_id,
	);
	if ( 'sendMessage' === $chat_action ) {
		$payload['chatInput'] = $chat_input;
	}

	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	$response = wp_remote_post(
		$webhook_url,
		array(
			'timeout'     => 30,
			'redirection' => 2,
			'headers'     => array(
				'Content-Type' => 'application/json',
				'Accept'       => 'application/json, text/plain',
			),
			'body'        => wp_json_encode( $payload ),
		)
	);

	if ( is_wp_error( $response ) ) {
		wp_send_json_error(
			array(
				'configured' => true,
				'message'    => __( 'We could not reach our concierge desk right now. Please try again in a moment.', 'the-grand-affair' ),
			),
			502
		);
	}

	$status   = (int) wp_remote_retrieve_response_code( $response );
	$raw_body = (string) wp_remote_retrieve_body( $response );
	$decoded  = json_decode( $raw_body, true );

	if ( $status < 200 || $status >= 400 ) {
		$err_msg = __( 'Our concierge desk could not complete that request right now. Please try again shortly.', 'the-grand-affair' );
		if ( is_array( $decoded ) && ! empty( $decoded['message'] ) && is_string( $decoded['message'] ) ) {
			$safe_msg = sanitize_text_field( $decoded['message'] );
			if ( '' !== $safe_msg && false === stripos( $safe_msg, 'http' ) ) {
				$err_msg = $safe_msg;
			}
		}

		wp_send_json_error(
			array(
				'configured' => true,
				'message'    => $err_msg,
			),
			502
		);
	}

	if ( 'loadPreviousSession' === $chat_action ) {
		$history = array();
		if ( is_array( $decoded ) && isset( $decoded['data'] ) && is_array( $decoded['data'] ) ) {
			foreach ( $decoded['data'] as $idx => $entry ) {
				if ( ! is_array( $entry ) ) {
					continue;
				}
				$content = '';
				if ( isset( $entry['kwargs']['content'] ) && is_string( $entry['kwargs']['content'] ) ) {
					$content = $entry['kwargs']['content'];
				} elseif ( isset( $entry['text'] ) && is_string( $entry['text'] ) ) {
					$content = $entry['text'];
				}
				if ( '' === trim( $content ) ) {
					continue;
				}

				$id_parts  = isset( $entry['id'] ) && is_array( $entry['id'] ) ? implode( ',', $entry['id'] ) : (string) ( $entry['id'] ?? '' );
				$sender    = ( false !== strpos( $id_parts, 'HumanMessage' ) || ( isset( $entry['sender'] ) && 'user' === $entry['sender'] ) ) ? 'user' : 'bot';
				$history[] = array(
					'id'     => (string) $idx,
					'sender' => $sender,
					'text'   => $content,
				);
			}
		}

		wp_send_json_success(
			array(
				'configured' => true,
				'sessionId'  => $session_id,
				'messages'   => $history,
			)
		);
	}

	$reply_text = tga_extract_chatbot_reply_text( $decoded, $raw_body );
	if ( '' === $reply_text ) {
		wp_send_json_error(
			array(
				'configured' => true,
				'message'    => __( 'Our concierge did not return a response. Please try asking again.', 'the-grand-affair' ),
			),
			502
		);
	}

	wp_send_json_success(
		array(
			'configured' => true,
			'sessionId'  => $session_id,
			'reply'      => $reply_text,
		)
	);
}
