<?php
/**
 * WordPress Theme Customizer Controls synchronized with tga_theme_options.
 *
 * Allows real-time visual preview in Appearance -> Customize for branding,
 * palette tokens, fonts, layout geometry, contact details, and homepage hero.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize checkbox value into boolean cleanly.
 *
 * @param mixed $checked Raw input.
 * @return bool
 */
function tga_sanitize_checkbox( $checked ): bool {
	return (bool) $checked;
}

/**
 * Register Customizer panels, sections, and live-preview settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer registry.
 */
function tga_customize_register( WP_Customize_Manager $wp_customize ): void {
	$defaults = tga_get_default_options();

	// Panel 1: Brand Identity & Header/Footer.
	$wp_customize->add_section(
		'tga_brand_section',
		array(
			'title'    => __( 'Atelier Branding & Header/Footer', 'the-grand-affair' ),
			'priority' => 20,
		)
	);

	$text_fields = array(
		'brand_name'                    => __( 'Business / Atelier Name', 'the-grand-affair' ),
		'brand_monogram'                => __( 'Crest Monogram (2 Letters)', 'the-grand-affair' ),
		'brand_tagline'                 => __( 'Brand Tagline', 'the-grand-affair' ),
		'brand_cities'                  => __( 'Cities Showcase Line', 'the-grand-affair' ),
		'header_cta_text'               => __( 'Header CTA Button Text', 'the-grand-affair' ),
		'footer_commission_eyebrow'     => __( 'Footer CTA Eyebrow', 'the-grand-affair' ),
		'footer_commission_headline'    => __( 'Footer CTA Headline (*italic*)', 'the-grand-affair' ),
		'footer_commission_cta_text'    => __( 'Footer Button Label', 'the-grand-affair' ),
		'footer_copyright'              => __( 'Footer Copyright ({year}, {brand})', 'the-grand-affair' ),
	);

	foreach ( $text_fields as $key => $label ) {
		$wp_customize->add_setting(
			"tga_theme_options[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"tga_ctrl_{$key}",
			array(
				'label'    => $label,
				'section'  => 'tga_brand_section',
				'settings' => "tga_theme_options[{$key}]",
				'type'     => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'tga_theme_options[header_transparent_home]',
		array(
			'type'              => 'option',
			'default'           => true,
			'sanitize_callback' => 'tga_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_header_transparent_home',
		array(
			'label'    => __( 'Transparent Floating Navbar Over Homepage Hero', 'the-grand-affair' ),
			'section'  => 'tga_brand_section',
			'settings' => 'tga_theme_options[header_transparent_home]',
			'type'     => 'checkbox',
		)
	);

	// Panel 2: Global Colors, Fonts & Geometry.
	$wp_customize->add_section(
		'tga_design_section',
		array(
			'title'    => __( 'Global Design, Colors & Typography', 'the-grand-affair' ),
			'priority' => 25,
		)
	);

	$color_fields = array(
		'color_bg_ivory'          => __( 'Primary Page Background (Ivory)', 'the-grand-affair' ),
		'color_bg_champagne'      => __( 'Alternate Section Surface (Champagne)', 'the-grand-affair' ),
		'color_primary'           => __( 'Primary Accent Color (Burgundy)', 'the-grand-affair' ),
		'color_primary_deep'      => __( 'Deep Accent / Footer Surface', 'the-grand-affair' ),
		'color_accent_gold'       => __( 'Muted Metallic Accent (Gold)', 'the-grand-affair' ),
		'color_accent_gold_light' => __( 'Light Metallic Accent', 'the-grand-affair' ),
		'color_ink'               => __( 'Primary Typography Ink', 'the-grand-affair' ),
	);

	foreach ( $color_fields as $key => $label ) {
		$wp_customize->add_setting(
			"tga_theme_options[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				"tga_ctrl_{$key}",
				array(
					'label'    => $label,
					'section'  => 'tga_design_section',
					'settings' => "tga_theme_options[{$key}]",
				)
			)
		);
	}

	$wp_customize->add_setting(
		'tga_theme_options[font_heading]',
		array(
			'type'              => 'option',
			'default'           => $defaults['font_heading'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_font_heading',
		array(
			'label'    => __( 'Display / Heading Serif Font', 'the-grand-affair' ),
			'section'  => 'tga_design_section',
			'settings' => 'tga_theme_options[font_heading]',
			'type'     => 'select',
			'choices'  => array(
				'Cormorant Garamond' => 'Cormorant Garamond',
				'Playfair Display'   => 'Playfair Display',
				'Cinzel'             => 'Cinzel',
				'EB Garamond'        => 'EB Garamond',
				'Bodoni Moda'        => 'Bodoni Moda',
			),
		)
	);

	$wp_customize->add_setting(
		'tga_theme_options[font_body]',
		array(
			'type'              => 'option',
			'default'           => $defaults['font_body'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_font_body',
		array(
			'label'    => __( 'Body & UI Sans Font', 'the-grand-affair' ),
			'section'  => 'tga_design_section',
			'settings' => 'tga_theme_options[font_body]',
			'type'     => 'select',
			'choices'  => array(
				'Plus Jakarta Sans' => 'Plus Jakarta Sans',
				'Inter'             => 'Inter',
				'DM Sans'           => 'DM Sans',
				'Work Sans'         => 'Work Sans',
				'Lora'              => 'Lora',
			),
		)
	);

	$wp_customize->add_setting(
		'tga_theme_options[border_radius_btn]',
		array(
			'type'              => 'option',
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_border_radius_btn',
		array(
			'label'       => __( 'Button Corner Radius (px)', 'the-grand-affair' ),
			'section'     => 'tga_design_section',
			'settings'    => 'tga_theme_options[border_radius_btn]',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 0,
				'max' => 40,
			),
		)
	);

	// Panel 3: Homepage Hero.
	$wp_customize->add_section(
		'tga_hero_section',
		array(
			'title'    => __( 'Homepage Cinematic Hero', 'the-grand-affair' ),
			'priority' => 30,
		)
	);

	$hero_texts = array(
		'hero_top_label'          => __( 'Top Wordmark Label', 'the-grand-affair' ),
		'hero_eyebrow'            => __( 'Chapter Subtitle / Founded Line', 'the-grand-affair' ),
		'hero_headline_line1'     => __( 'Headline Line 1', 'the-grand-affair' ),
		'hero_headline_line2'     => __( 'Headline Line 2 (Italic)', 'the-grand-affair' ),
		'hero_description'        => __( 'Hero Supporting Line', 'the-grand-affair' ),
		'hero_primary_cta_text'   => __( 'Primary CTA Label', 'the-grand-affair' ),
		'hero_secondary_cta_text' => __( 'Secondary CTA Label', 'the-grand-affair' ),
	);

	foreach ( $hero_texts as $key => $label ) {
		$wp_customize->add_setting(
			"tga_theme_options[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"tga_ctrl_{$key}",
			array(
				'label'    => $label,
				'section'  => 'tga_hero_section',
				'settings' => "tga_theme_options[{$key}]",
				'type'     => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'tga_theme_options[hero_overlay_opacity]',
		array(
			'type'              => 'option',
			'default'           => 55,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_hero_overlay_opacity',
		array(
			'label'       => __( 'Dark Overlay Intensity (%)', 'the-grand-affair' ),
			'section'     => 'tga_hero_section',
			'settings'    => 'tga_theme_options[hero_overlay_opacity]',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 10,
				'max'  => 90,
				'step' => 5,
			),
		)
	);

	// Panel 4: Contact & Social Details.
	$wp_customize->add_section(
		'tga_contact_section',
		array(
			'title'    => __( 'Contact Information & Socials', 'the-grand-affair' ),
			'priority' => 35,
		)
	);

	$contact_fields = array(
		'contact_email'             => array( __( 'Business Email', 'the-grand-affair' ), 'sanitize_email' ),
		'contact_phone'             => array( __( 'Primary Telephone', 'the-grand-affair' ), 'sanitize_text_field' ),
		'contact_secondary_phone'   => array( __( 'Secondary Telephone', 'the-grand-affair' ), 'sanitize_text_field' ),
		'contact_address'           => array( __( 'Primary Salon Address', 'the-grand-affair' ), 'sanitize_text_field' ),
		'contact_secondary_address' => array( __( 'Secondary Salon Address', 'the-grand-affair' ), 'sanitize_text_field' ),
		'contact_hours'             => array( __( 'Salon Appointment Hours', 'the-grand-affair' ), 'sanitize_text_field' ),
		'social_instagram'          => array( __( 'Instagram URL', 'the-grand-affair' ), 'esc_url_raw' ),
		'social_pinterest'          => array( __( 'Pinterest URL', 'the-grand-affair' ), 'esc_url_raw' ),
		'social_linkedin'           => array( __( 'LinkedIn URL', 'the-grand-affair' ), 'esc_url_raw' ),
	);

	foreach ( $contact_fields as $key => $meta ) {
		$wp_customize->add_setting(
			"tga_theme_options[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $meta[1],
			)
		);
		$wp_customize->add_control(
			"tga_ctrl_{$key}",
			array(
				'label'    => $meta[0],
				'section'  => 'tga_contact_section',
				'settings' => "tga_theme_options[{$key}]",
				'type'     => 'text',
			)
		);
	}

	// Panel 5: Celebration Concierge Chatbot UI (webhook stays strictly server-side in Atelier Studio).
	$wp_customize->add_section(
		'tga_chatbot_section',
		array(
			'title'       => __( 'Celebration Concierge Chatbot', 'the-grand-affair' ),
			'description' => __( 'Customize visible concierge copy here. Set your private n8n webhook URL securely under Atelier Studio → Concierge Chatbot.', 'the-grand-affair' ),
			'priority'    => 40,
		)
	);

	$wp_customize->add_setting(
		'tga_theme_options[chatbot_enabled]',
		array(
			'type'              => 'option',
			'default'           => true,
			'sanitize_callback' => 'tga_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'tga_ctrl_chatbot_enabled',
		array(
			'label'    => __( 'Enable Floating Concierge Launcher', 'the-grand-affair' ),
			'section'  => 'tga_chatbot_section',
			'settings' => 'tga_theme_options[chatbot_enabled]',
			'type'     => 'checkbox',
		)
	);

	$chatbot_fields = array(
		'chatbot_wordmark'          => array( __( 'Header Wordmark (Blank = Business Name)', 'the-grand-affair' ), 'sanitize_text_field' ),
		'chatbot_subtitle'          => array( __( 'Header Subtitle', 'the-grand-affair' ), 'sanitize_text_field' ),
		'chatbot_tooltip'           => array( __( 'Launcher Tooltip Label', 'the-grand-affair' ), 'sanitize_text_field' ),
		'chatbot_welcome_title'     => array( __( 'Welcome Card Title', 'the-grand-affair' ), 'sanitize_text_field' ),
		'chatbot_welcome_subtitle'  => array( __( 'Welcome Greeting Copy', 'the-grand-affair' ), 'sanitize_textarea_field' ),
		'chatbot_input_placeholder' => array( __( 'Input Placeholder', 'the-grand-affair' ), 'sanitize_text_field' ),
		'chatbot_prompts_label'     => array( __( 'Suggested Topics Label', 'the-grand-affair' ), 'sanitize_text_field' ),
	);

	foreach ( $chatbot_fields as $key => $meta ) {
		$wp_customize->add_setting(
			"tga_theme_options[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $meta[1],
			)
		);
		$wp_customize->add_control(
			"tga_ctrl_{$key}",
			array(
				'label'    => $meta[0],
				'section'  => 'tga_chatbot_section',
				'settings' => "tga_theme_options[{$key}]",
				'type'     => 'chatbot_welcome_subtitle' === $key ? 'textarea' : 'text',
			)
		);
	}
}
add_action( 'customize_register', 'tga_customize_register' );
