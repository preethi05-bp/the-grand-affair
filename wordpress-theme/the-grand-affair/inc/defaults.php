<?php
/**
 * Default theme configuration, helpers, and reusable demo content definitions.
 *
 * All business copy, imagery, packages, themes, and navigation fallbacks live here
 * as editable defaults so any client can rebrand the site without modifying code.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default option structure matching the initial showcase design.
 *
 * @return array<string, mixed>
 */
function tga_get_default_options(): array {
	return array(
		// 1. Brand Identity
		'brand_name'                    => 'THE GRAND AFFAIR',
		'brand_monogram'                => 'GA',
		'brand_tagline'                 => 'Every Celebration, A Masterpiece.',
		'brand_cities'                  => 'Paris · Lake Como · New York · Jaipur',
		'header_cta_text'               => 'Inquire',
		'header_cta_url'                => '',
		'header_transparent_home'       => true,

		// 2. Global Design Tokens
		'color_primary'                 => '#4A1822',
		'color_primary_deep'            => '#2E0D14',
		'color_accent_gold'             => '#A68446',
		'color_accent_gold_light'       => '#C6A86E',
		'color_bg_ivory'                => '#FAF7F2',
		'color_bg_champagne'            => '#EFE7DA',
		'color_ink'                     => '#1C1716',
		'font_heading'                  => 'Cormorant Garamond',
		'font_body'                     => 'Plus Jakarta Sans',
		'border_radius_btn'             => 0,
		'border_radius_card'            => 0,
		'container_max_width'           => 1320,
		'section_spacing'               => 'editorial',

		// 3. Contact & Social Links
		'contact_primary_title'         => 'New York Salon',
		'contact_address'               => '428 Mercer Street, Suite 4B, SoHo, New York, NY 10013',
		'contact_secondary_title'       => 'Paris Salon',
		'contact_secondary_address'     => '18 Place Vendôme, 75001 Paris, France',
		'contact_phone'                 => '+1 (212) 555-0194',
		'contact_secondary_phone'       => '+33 1 42 68 55 10',
		'contact_email'                 => 'atelier@thegrandaffair.com',
		'contact_hours'                 => 'Tuesday – Saturday · 10:00 AM – 6:30 PM (By Private Appointment)',
		'social_instagram'              => 'https://instagram.com',
		'social_pinterest'              => 'https://pinterest.com',
		'social_linkedin'               => 'https://linkedin.com',

		// 4. Footer Settings
		'footer_commission_eyebrow'     => 'Private Commissions',
		'footer_commission_headline'    => 'Begin your celebration with *our atelier*.',
		'footer_commission_description' => 'We accept twelve bespoke productions annually across North America, Europe, and South Asia to ensure devoted architectural and creative attention.',
		'footer_commission_cta_text'    => 'Request a Private Consultation',
		'footer_commission_cta_url'     => '',
		'footer_copyright'              => '© {year} {brand}. All rights reserved.',
		'footer_craft_note'             => 'Crafted for timeless celebrations',

		// 5. Homepage Layout Order & Visibility
		'home_section_order'            => array( 'hero', 'about', 'events', 'themes', 'experience', 'packages', 'gallery', 'testimonials', 'contact' ),
		'home_section_enabled'          => array(
			'hero'         => true,
			'about'        => true,
			'events'       => true,
			'themes'       => true,
			'experience'   => true,
			'packages'     => true,
			'gallery'      => true,
			'testimonials' => true,
			'contact'      => true,
		),

		// 6. Hero Content & Motion
		'hero_top_label'                => 'THE GRAND AFFAIR',
		'hero_eyebrow'                  => 'Bespoke celebrations · Since 2016',
		'hero_headline_line1'           => 'Every Celebration,',
		'hero_headline_line2'           => 'A Masterpiece.',
		'hero_description'              => 'Thoughtfully designed celebrations. Unforgettable experiences.',
		'hero_media_type'               => 'video',
		'hero_video_id'                 => 0,
		'hero_video_url'                => '',
		'hero_image_id'                 => 0,
		'hero_image_url'                => '',
		'hero_overlay_opacity'          => 55,
		'hero_primary_cta_text'         => 'Explore Our Themes',
		'hero_primary_cta_url'          => '',
		'hero_secondary_cta_text'       => 'Plan Your Event',
		'hero_secondary_cta_url'        => '',
		'hero_scroll_label'             => 'Scroll to Explore',
		'hero_enable_parallax'          => true,
		'hero_enable_animations'        => true,

		// 7. Homepage About & Editorial Content
		'about_eyebrow'                 => 'The Atelier',
		'about_heading'                 => 'Architecture, florals, and unhurried hospitality.',
		'about_italic_word'             => 'unhurried hospitality',
		'about_lead'                    => 'Founded in 2016, our atelier is an international wedding and celebration house dedicated to composing deeply personal environments that feel both monumental and effortlessly intimate.',
		'about_body'                    => 'Every commission begins with light, proportion, and narrative. Rather than applying templates, our directors orchestrate bespoke florals, custom table architecture, and sensory pacing tailored to historic estates, private villas, and cultural landmarks.',
		'about_image_id'                => 0,
		'about_caption'                 => 'Atelier Desk · Custom cotton stationery, floor plan drafting & seasonal florals',
		'about_cta_text'                => 'Our Philosophy & Approach',
		'about_cta_url'                 => '',
		'about_page_eyebrow'            => 'About The Maison',
		'about_page_heading'            => 'Quietly monumental celebrations, crafted by *architects of atmosphere*.',
		'about_page_description'        => '',
		'about_story_eyebrow'            => 'Company Introduction',
		'about_story_heading'            => 'An atelier born from *spatial design* and classic hospitality.',
		'about_mission_heading'          => 'Our Mission',
		'about_mission'                  => 'To create thoughtful celebrations that bring people together through meaningful design and gracious hospitality.',
		'about_vision_heading'           => 'Our Vision',
		'about_vision'                   => 'A world where every gathering feels personal, considered, and enduring.',
		'about_philosophy_eyebrow'       => 'Our Philosophy',
		'about_philosophy_heading'       => 'Three principles that govern *every commission*',
		'about_philosophy_description'   => 'Luxury is never loud. It lives in proportion, tactile materials, and the ease felt by every guest.',
		'about_approach_eyebrow'         => 'Our Approach',
		'about_approach_heading'         => 'From first sketch to *final encore*',
		'about_approach_description'     => 'Our methodology balances artistic discovery with disciplined planning and calm on-site stewardship.',
		'about_next_step_eyebrow'        => 'Next Step',
		'about_next_step_heading'        => 'Explore our signature worlds in 360° or schedule a private dialogue.',
		'about_experience_cta_text'      => 'Preview 360° Themes',
		'about_contact_cta_text'         => 'Inquire With Us',
		'philosophy_pillars'            => array(
			array(
				'number'      => '01',
				'title'       => 'Architectural Restraint',
				'description' => 'We begin with the bone structure of a venue—light, proportion, and sightlines—allowing space to breathe rather than overwhelming it with excess.',
			),
			array(
				'number'      => '02',
				'title'       => 'Sensory Choreography',
				'description' => 'From the cadence of string quartets at twilight to bespoke linen weaves and botanical scenting, every hour unfolds as an intentional act.',
			),
			array(
				'number'      => '03',
				'title'       => 'Uncompromising Stewardship',
				'description' => 'We accept a strictly limited calendar each season so our founding directors personally oversee every sketch, tasting, and production cue.',
			),
		),
		'about_page_metrics'            => array(
			array(
				'value' => '12',
				'label' => 'Annual Commissions Cap',
			),
			array(
				'value' => '180+',
				'label' => 'Bespoke Celebrations',
			),
			array(
				'value' => '4 Salons',
				'label' => 'Global Production Hubs',
			),
		),
		'planning_approach'             => array(
			array(
				'phase'  => 'Phase I · Discovery & Vision',
				'title'  => 'Narrative & Aesthetic Direction',
				'detail' => 'Intimate consultations to articulate your story, curate a bespoke visual monograph, and establish an unhurried production roadmap.',
			),
			array(
				'phase'  => 'Phase II · Venue & Spatial Design',
				'title'  => 'Architectural & 360° Pre-Visualization',
				'detail' => 'Private site scouting, scale floor plans, custom lighting plots, and interactive 360° theme previews before a single stem is ordered.',
			),
			array(
				'phase'  => 'Phase III · Artisanal Curation',
				'title'  => 'Couture Florals, Gastronomy & Sound',
				'detail' => 'Assembling Michelin-caliber culinary partners, master florists, calligraphers, and live orchestras unified under one creative director.',
			),
			array(
				'phase'  => 'Phase IV · White-Glove Production',
				'title'  => 'Seamless Weekend Execution',
				'detail' => 'Discreet on-site direction managing multi-day hospitality, concierge logistics, and every behind-the-scenes detail with calm precision.',
			),
		),

		// 8. Homepage Section Copy
		'events_eyebrow'                => 'Curated Celebrations',
		'events_heading'                => 'Occasions shaped with poise',
		'events_italic_word'            => 'poise',
		'events_description'            => 'From multi-day destination weddings to discreet executive galas, each gathering is produced with editorial clarity and bespoke warmth.',
		'events_cta_text'               => 'View All Celebrations',
		'events_cta_url'                => '',

		'themes_eyebrow'                => 'Aesthetic Worlds',
		'themes_heading'                => 'The Signature Theme Gallery',
		'themes_italic_word'            => 'Theme Gallery',
		'themes_description'            => 'Six distinct atmospheric worlds—each composed through material palettes, architectural florals, and candlelit staging.',
		'themes_cta_text'               => 'Explore All Themes',
		'themes_cta_url'                => '',

		'exp_eyebrow'                   => 'Signature 360° Experience',
		'exp_heading'                   => 'Step inside your celebration before it is built',
		'exp_italic_word'               => 'before it is built',
		'exp_description'               => 'Explore our signature themes through our interactive 360° spatial architecture—previewing lighting plots, floral installations, and tabletop sightlines.',
		'exp_cta_text'                  => 'Open 360° Studio Architecture',
		'exp_cta_url'                   => '',

		'packages_eyebrow'              => 'Commission Tiers',
		'packages_heading'              => 'Bespoke Planning Packages',
		'packages_italic_word'          => 'Planning Packages',
		'packages_description'          => 'Three tailored levels of partnership designed around the scale, geography, and creative ambition of your celebration.',

		'gallery_eyebrow'               => 'The Celebration Archive',
		'gallery_heading'               => 'A collected record of *meaningful moments*.',
		'gallery_italic_word'           => 'meaningful moments',
		'gallery_description'            => 'Explore the celebrations, spaces, and details shaped by our atelier.',
		'gallery_cta_text'              => 'Explore the Gallery',
		'gallery_cta_url'               => '',

		'contact_cta_eyebrow'           => 'Private Commissions',
		'contact_cta_heading'           => 'Begin your celebration with *our atelier*.',
		'contact_cta_description'        => 'Tell us about the gathering you envision. Our directors will help shape its next chapter.',
		'contact_cta_text'              => 'Plan Your Event',
		'contact_cta_url'               => '',

		// 9. Testimonials
		'testimonials'                  => array(
			array(
				'quote'  => 'Walking into the Villa Balbiano conservatory felt like stepping inside a painting we had only whispered about. Every candle, every note of the quartet, felt effortless and deeply ours.',
				'author' => 'Camille & Julian Vance',
				'event'  => 'Three-Day Estate Wedding · Lake Como',
			),
			array(
				'quote'  => 'An extraordinary gift: monumental scale executed with quiet intimacy. Our guests are still speaking of the evening as the finest gathering they have ever attended.',
				'author' => 'Rohan & Devika Kapoor',
				'event'  => 'Palace Courtyard Celebration · Jaipur',
			),
		),

		// 10. Customizer & Page Extensions
		'bespoke_addons'                => array(
			array(
				'title'       => '360° Custom Venue Digital Twin',
				'description' => 'Bespoke equirectangular 3D pre-visualization of your actual chosen estate with custom floral and lighting plots.',
			),
			array(
				'title'       => 'Multi-Day Hospitality Concierge',
				'description' => 'Dedicated bilingual concierge desk managing private aviation, villa buyouts, yacht charters, and curated guest excursions.',
			),
			array(
				'title'       => 'Editorial Print & Stationery Atelier',
				'description' => 'Custom crest illustration, letterpress cotton suites, hand-dyed silk ribbons, and wax-sealed welcome folios.',
			),
			array(
				'title'       => 'Architectural Tenting & Pavilions',
				'description' => 'Custom glass or clear-span structures engineered with hardwood flooring, draped ceilings, and integrated climate control.',
			),
		),

		// 11. Enquiry Form Builder & Delivery
		'enquiry_form_eyebrow'          => 'Commission Dossier',
		'enquiry_form_heading'          => 'Tell us about your celebration',
		'enquiry_submit_text'           => 'Submit Private Inquiry',
		'enquiry_privacy_note'          => 'All inquiries are held in strict confidence by our private client directors.',
		'enquiry_success_heading'       => 'Thank you, {name}.',
		'enquiry_success_message'       => 'Your private inquiry has been logged with our Senior Concierge Desk. One of our founding directors will respond within 24 hours to arrange a private salon or virtual consultation.',
		'enquiry_error_message'         => 'We could not submit your inquiry right now. Please review your details and try again.',
		'enquiry_notification_email'    => '',
		'enquiry_external_api_url'      => '',
		'enquiry_fields_config'         => array(
			'full_name'        => array( 'label' => 'Full Name', 'enabled' => true, 'required' => true ),
			'email'            => array( 'label' => 'Email Address', 'enabled' => true, 'required' => true ),
			'phone'            => array( 'label' => 'Telephone', 'enabled' => true, 'required' => false ),
			'event_type'       => array( 'label' => 'Celebration Type', 'enabled' => true, 'required' => true ),
			'selected_package' => array( 'label' => 'Planning Tier', 'enabled' => true, 'required' => false ),
			'preferred_theme'  => array( 'label' => 'Signature Theme Direction', 'enabled' => true, 'required' => false ),
			'flower_color'     => array( 'label' => 'Flower Palette', 'enabled' => true, 'required' => false ),
			'lighting'         => array( 'label' => 'Lighting Direction', 'enabled' => true, 'required' => false ),
			'decor'            => array( 'label' => 'Decor Focus', 'enabled' => true, 'required' => false ),
			'event_date'       => array( 'label' => 'Target Month & Year', 'enabled' => true, 'required' => false ),
			'location'         => array( 'label' => 'Preferred Destination / Venue', 'enabled' => true, 'required' => false ),
			'guest_count'      => array( 'label' => 'Estimated Guest Count', 'enabled' => true, 'required' => false ),
			'budget'           => array( 'label' => 'Estimated Budget', 'enabled' => false, 'required' => false ),
			'vision'           => array( 'label' => 'Your Vision & Atmosphere', 'enabled' => true, 'required' => true ),
		),

		// 12. Celebration Concierge Chatbot (Luxury n8n Concierge)
		'chatbot_enabled'              => true,
		'chatbot_webhook_url'          => '',
		'chatbot_wordmark'             => '',
		'chatbot_subtitle'             => 'Your Celebration Concierge',
		'chatbot_tooltip'              => 'Chat with our concierge',
		'chatbot_welcome_title'        => 'Welcome to The Grand Affair',
		'chatbot_welcome_subtitle'     => 'Every celebration deserves a masterpiece. How may we help you plan yours?',
		'chatbot_input_placeholder'    => 'Ask us about your celebration...',
		'chatbot_prompts_label'        => 'Suggested Inquiries',
		'chatbot_prompts'              => array(
			'Explore Wedding Themes',
			'Discover Our Packages',
			'Plan My Celebration',
			'Explore Our 360° Experience',
			'Speak About an Event',
		),
	);
}

/**
 * Retrieve all merged theme options cleanly.
 *
 * @return array<string, mixed>
 */
function tga_get_options(): array {
	static $cached = null;
	if ( null !== $cached && ! is_customize_preview() ) {
		return $cached;
	}

	$defaults = tga_get_default_options();
	$saved    = get_option( 'tga_theme_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$merged = wp_parse_args( $saved, $defaults );
	$saved_order = isset( $saved['home_section_order'] ) && is_array( $saved['home_section_order'] ) ? $saved['home_section_order'] : array();
	$merged['home_section_order'] = array_values( array_unique( array_merge( $saved_order, $defaults['home_section_order'] ) ) );

	// Merge nested associative option maps explicitly.
	foreach ( array( 'home_section_enabled', 'enquiry_fields_config' ) as $nested_key ) {
		if ( isset( $defaults[ $nested_key ] ) && is_array( $defaults[ $nested_key ] ) ) {
			$saved_nested          = isset( $saved[ $nested_key ] ) && is_array( $saved[ $nested_key ] ) ? $saved[ $nested_key ] : array();
			$merged[ $nested_key ] = wp_parse_args( $saved_nested, $defaults[ $nested_key ] );
		}
	}

	if ( ! is_customize_preview() ) {
		$cached = $merged;
	}

	return $merged;
}

/**
 * Flush internal options static cache after admin save.
 */
function tga_reset_options_cache(): void {
	// Handled cleanly per-request; placeholder hook for extensions.
}

/**
 * Retrieve a single theme option with optional fallback.
 *
 * @param string $key     Option key inside tga_theme_options.
 * @param mixed  $default Optional override default.
 * @return mixed
 */
function tga_get_option( string $key, $default = null ) {
	$options = tga_get_options();
	if ( array_key_exists( $key, $options ) ) {
		return $options[ $key ];
	}
	return $default;
}

/**
 * Format text with `*italicized phrase*` markers cleanly into safe HTML.
 *
 * @param string $text Raw plain text with optional *phrase* markers.
 * @return string Escaped safe HTML.
 */
function tga_format_editorial_text( string $text, string $italic_phrase = '' ): string {
	$escaped = esc_html( $text );

	if ( false !== strpos( $escaped, '*' ) ) {
		$escaped = preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', $escaped );
		return $escaped ? $escaped : esc_html( $text );
	}

	if ( '' !== $italic_phrase ) {
		$target = esc_html( $italic_phrase );
		if ( false !== strpos( $escaped, $target ) ) {
			return str_replace( $target, '<em>' . $target . '</em>', $escaped );
		}
	}

	return $escaped;
}

/**
 * Resolve page URL for template slugs cleanly with graceful home/slug fallbacks.
 *
 * @param string $template_file Template relative path under templates/.
 * @param string $fallback_slug Fallback URL slug if page is not assigned yet.
 * @return string
 */
function tga_get_template_page_url( string $template_file, string $fallback_slug = '' ): string {
	static $url_cache = array();
	if ( isset( $url_cache[ $template_file ] ) ) {
		return $url_cache[ $template_file ];
	}

	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => $template_file,
			'number'     => 1,
		)
	);

	if ( ! empty( $pages ) ) {
		$url_cache[ $template_file ] = get_permalink( $pages[0]->ID );
		return $url_cache[ $template_file ];
	}

	if ( '' !== $fallback_slug ) {
		$page_by_path = get_page_by_path( $fallback_slug );
		if ( $page_by_path instanceof WP_Post ) {
			$url_cache[ $template_file ] = get_permalink( $page_by_path->ID );
			return $url_cache[ $template_file ];
		}
		$url_cache[ $template_file ] = home_url( '/' . trim( $fallback_slug, '/' ) . '/' );
		return $url_cache[ $template_file ];
	}

	$url_cache[ $template_file ] = home_url( '/' );
	return $url_cache[ $template_file ];
}

/**
 * Default Service / Event Offerings catalog used before CPT records are created or imported.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_default_services(): array {
	$base = TGA_THEME_URI . '/assets/images/';
	return array(
		array(
			'slug'       => 'weddings',
			'number'     => '01',
			'title'      => 'Weddings',
			'subtitle'   => 'Multi-Day Destination & Estate Ceremonies',
			'price'      => '60 – 450 Guests',
			'content'    => 'From historic châteaux in Provence to palatial courtyards in Udaipur, we orchestrate multi-day wedding weekends defined by emotional resonance and timeless beauty.',
			'highlights' => array(
				'Full-weekend itinerary & guest concierge',
				'Architectural ceremony & tenting design',
				'Custom floral installations & tablescapes',
			),
			'image_url'  => $base . 'event-wedding.jpg',
			'image_alt'  => 'Outdoor limestone villa wedding ceremony with ivory rose arch at golden hour',
		),
		array(
			'slug'       => 'engagements',
			'number'     => '02',
			'title'      => 'Engagements',
			'subtitle'   => 'Intimate Soirées & Milestone Proposals',
			'price'      => '20 – 150 Guests',
			'content'    => 'Candlelit cocktail evenings, private rooftop terraces, and bespoke salon dinners designed to announce your union in effortless, understated style.',
			'highlights' => array(
				'Private terrace & salon transformations',
				'Curated champagne & sommelier pairings',
				'Live acoustic ensembles & ambient lighting',
			),
			'image_url'  => $base . 'event-engagement.jpg',
			'image_alt'  => 'Blush and ivory floral ring-ceremony backdrop with intimate seating and candlelit accents',
		),
		array(
			'slug'       => 'receptions',
			'number'     => '03',
			'title'      => 'Receptions',
			'subtitle'   => 'Black-Tie Galas & Candlelit Banquets',
			'price'      => '80 – 500 Guests',
			'content'    => 'Dramatic evening reveals featuring towering floral sculptures, theatrical lighting transitions, and seated gastronomy orchestrated to perfection.',
			'highlights' => array(
				'Grand ballroom & conservatory staging',
				'Bespoke linen, porcelain & crystal curation',
				'Choreographed entertainment & after-party transitions',
			),
			'image_url'  => $base . 'event-reception.jpg',
			'image_alt'  => 'Opulent evening wedding reception banquet with white orchids and burgundy florals',
		),
		array(
			'slug'       => 'birthdays',
			'number'     => '04',
			'title'      => 'Birthdays',
			'subtitle'   => 'Milestone Dinners & Private Estate Celebrations',
			'price'      => '18 – 180 Guests',
			'content'    => 'Elevated milestone gatherings—from 30th vineyard weekends to black-tie 50th conservatory dinners—tailored around art, cuisine, and spirited hospitality.',
			'highlights' => array(
				'Bespoke theme styling & menu printing',
				'Private chef tables & wine cellar buyouts',
				'Curated musical talent & lounge vignettes',
			),
			'image_url'  => $base . 'event-birthday.jpg',
			'image_alt'  => 'Milestone birthday dinner in a glass conservatory with golden candlelight',
		),
		array(
			'slug'       => 'corporate',
			'number'     => '05',
			'title'      => 'Corporate Events',
			'subtitle'   => 'Brand Maisons, Executive Galas & Launches',
			'price'      => '40 – 600 Guests',
			'content'    => 'Museum-grade experiential environments for luxury fashion houses, private equity summits, and cultural foundations demanding poise and discretion.',
			'highlights' => array(
				'VIP hospitality & protocol management',
				'Spatial branding & architectural lighting',
				'Press-ready staging & acoustic engineering',
			),
			'image_url'  => $base . 'event-corporate.jpg',
			'image_alt'  => 'Refined black-tie corporate gala dinner inside a grand architectural hall',
		),
	);
}

/**
 * Default Planning Packages used when CPT items are not yet populated.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_default_packages(): array {
	return array(
		array(
			'slug'       => 'atelier-curation',
			'tier'       => 'Tier I',
			'title'      => 'Atelier Curation',
			'subtitle'   => 'Design Direction & Event Styling',
			'ideal_for'  => 'Intimate Soirées, Engagements & Milestone Dinners',
			'price'      => 'From $18,000',
			'description' => 'Created for hosts who have secured their venue and wish to entrust the complete visual narrative, floral architecture, and tabletop styling to our creative studio.',
			'inclusions' => array(
				'Dedicated Creative Director & Styling Lead',
				'Bespoke Aesthetic Monograph & Color Architecture',
				'Interactive 360° Theme Preview Consultation',
				'Custom Floral, Linen & Tabletop Procurement',
				'Curated Stationery & Print Direction',
				'On-Site Styling & Design Installation Team',
			),
			'featured'   => false,
		),
		array(
			'slug'       => 'grand-production',
			'tier'       => 'Tier II',
			'title'      => 'The Grand Production',
			'subtitle'   => 'Full-Service Planning & Creative Direction',
			'ideal_for'  => 'Signature Weddings, Black-Tie Receptions & Executive Galas',
			'price'      => 'From $42,000',
			'description' => 'Our cornerstone engagement. End-to-end stewardship encompassing venue scouting, bespoke design architecture, artisan curation, budget stewardship, and white-glove production.',
			'inclusions' => array(
				'Everything in Atelier Curation',
				'Global Venue Scouting & Contract Negotiation',
				'Unlimited Planning Sessions & Private Tastings',
				'Full Lighting, Sound & Spatial CAD Floor Plans',
				'Complete Vendor Assembly & Production Scheduling',
				'Senior Producer + 4 On-Site Coordinators on Event Day',
			),
			'featured'   => true,
		),
		array(
			'slug'       => 'royal-bespoke',
			'tier'       => 'Tier III',
			'title'      => 'Maison Bespoke',
			'subtitle'   => 'Multi-Day Destination & Palace Stewardship',
			'ideal_for'  => 'Destination Wedding Weekends & Royal Heritage Celebrations',
			'price'      => 'Custom Private Quote',
			'description' => 'An all-encompassing multi-day production reserved for complex international estates and multi-event celebrations requiring private concierge logistics and custom architectural builds.',
			'inclusions' => array(
				'Direct Oversight by Founding Partners',
				'3–5 Day Multi-Event Creative & Operational Direction',
				'VIP Guest Concierge, Aviation & Villa Buyouts',
				'Custom Structural Builds, Tenting & Stage Engineering',
				'Private Security, Protocol & Press Discretion',
				'Dedicated 10+ Member On-Site Production Maison',
			),
			'featured'   => false,
		),
	);
}

/**
 * Helper computing spherical 3D direction unit vector from equirectangular U/V coordinates.
 *
 * @param float $u Horizontal UV (0..1).
 * @param float $v Vertical UV (0..1).
 * @return array<string, float>
 */
function tga_uv_to_coordinates( float $u, float $v ): array {
	$phi       = $u * M_PI * 2;
	$theta     = $v * M_PI;
	$sin_theta = sin( $theta );

	return array(
		'x' => round( cos( $phi ) * $sin_theta, 4 ),
		'y' => round( cos( $theta ), 4 ),
		'z' => round( sin( $phi ) * $sin_theta, 4 ),
	);
}

/**
 * Helper formatting a 360 hotspot structure.
 *
 * @param string $id      Unique hotspot slug.
 * @param string $type    Category type (Stage, Entrance, Seating, Lighting, Dining, Decorations).
 * @param string $label   Display title.
 * @param float  $u       Equirectangular horizontal ratio (0..1).
 * @param float  $v       Equirectangular vertical ratio (0..1).
 * @param string $summary Description.
 * @return array<string, mixed>
 */
function tga_build_hotspot( string $id, string $type, string $label, float $u, float $v, string $summary ): array {
	return array(
		'id'             => $id,
		'type'           => $type,
		'label'          => $label,
		'u'              => $u,
		'v'              => $v,
		'coordinates'    => tga_uv_to_coordinates( $u, $v ),
		'previewPercent' => array(
			'x' => (int) round( $u * 100 ),
			'y' => (int) round( $v * 100 ),
		),
		'summary'        => $summary,
	);
}

/**
 * Default 6 signature 360° Event Themes & Hotspot architecture.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_default_themes(): array {
	$img_base  = TGA_THEME_URI . '/assets/images/';
	$pano_base = TGA_THEME_URI . '/assets/panoramas/';

	return array(
		array(
			'slug'             => 'royal-elegance',
			'title'            => 'Royal Elegance',
			'category_group'   => 'palatial-heritage',
			'venue_name'       => 'Grand Galerie Ballroom',
			'mood'             => 'Palatial, Candlelit, Regal',
			'venue_fit'        => 'Historic Ballrooms, Palaces & Heritage Mansions',
			'palette'          => array( '#FAF7F2', '#4A1822', '#A68446' ),
			'palette_names'    => 'Ivory · Deep Burgundy · Antique Gold',
			'description'      => 'Gilded architectural moldings, velvet drapery in oxblood and champagne, crystal chandeliers, and cascading white garden roses anchored by tall antique tapers.',
			'experience_desc'  => 'Design direction: an ivory-and-gold ceremonial stage with abundant garden roses, crystal chandeliers, formal seating, and a flower-lined aisle in a gilded ballroom.',
			'details'          => array(
				'Hand-pressed cotton menus with burgundy wax seals',
				'Tiered crystal candelabra & brushed brass chargers',
				'String quartet prelude transitioning to full chamber ensemble',
			),
			'preview_image'    => $img_base . 'theme-royal-elegance.jpg',
			'image_alt'        => 'Royal Elegance theme with gilded ballroom, burgundy velvet and ivory roses',
			'panorama_src'     => $pano_base . 'royal-elegance.jpg',
			'initial_yaw'      => 165,
			'initial_pitch'    => 2,
			'use_placeholder'  => false,
			'hotspots'         => array(
				tga_build_hotspot( 're-stage', 'Stage', 'Grand Gallery Stage', 0.45, 0.50, 'Framed neoclassical gallery archway dressed as the ceremonial altar and chamber orchestra focal stage.' ),
				tga_build_hotspot( 're-entrance', 'Entrance', 'Grand Salon Entrance', 0.94, 0.50, 'Double-height paneled entrance portal opening from the champagne reception gallery into the main ballroom.' ),
				tga_build_hotspot( 're-seating', 'Seating', 'Recital Lounge & Seating', 0.08, 0.62, 'Intimate prelude seating encircling the white concert grand piano for aperitif recitals.' ),
				tga_build_hotspot( 're-lighting', 'Lighting', 'Gilded Crystal Chandelier', 0.46, 0.28, 'Central hand-gilded ceiling medallion and tiered crystal chandelier paired with warm 2,700K uplighting.' ),
				tga_build_hotspot( 're-dining', 'Dining', 'Imperial Banquet Floor', 0.52, 0.68, 'Inlaid parquetry banquet floor arranged for long ivory-linen tables, crystal stemware, and gold flatware.' ),
				tga_build_hotspot( 're-decorations', 'Decorations', 'Draped Arches & Pilasters', 0.69, 0.48, 'Sculpted caryatid pilasters, champagne silk window drapery, and ivory garden rose urns lining the hall.' ),
			),
		),
		array(
			'slug'             => 'garden-romance',
			'title'            => 'Garden Romance',
			'category_group'   => 'botanical-coastal',
			'venue_name'       => 'Limestone Fountain Gardens',
			'mood'             => 'Botanical, Sun-Drenched, Poetic',
			'venue_fit'        => 'Estate Orangeries, Vineyards & Botanical Pavilions',
			'palette'          => array( '#F6F1E9', '#8A947B', '#C6A86E' ),
			'palette_names'    => 'Soft Linen · Sage Botanical · Champagne',
			'description'      => 'Heirloom English roses, trailing jasmine, and delicate wisteria suspended above weathered stone and French oak tables dressed in raw silk runners.',
			'experience_desc'  => 'Design direction: a floral ceremony arch, layered garden arrangements, warm festoon lighting, candlelit dining, and oak-chair seating across an estate lawn.',
			'details'          => array(
				'Asymmetric meadow aisle & living botanical arches',
				'Hand-blown tinted coupe glassware & linen napkins',
				'Golden-hour aperitivo amid manicured topiaries',
			),
			'preview_image'    => $img_base . 'theme-garden-romance.jpg',
			'image_alt'        => 'Garden Romance theme in an estate pavilion draped in climbing roses and wisteria',
			'panorama_src'     => $pano_base . 'garden-romance.jpg',
			'initial_yaw'      => 180,
			'initial_pitch'    => 0,
			'use_placeholder'  => false,
			'hotspots'         => array(
				tga_build_hotspot( 'gr-stage', 'Stage', 'Fountain Ceremony Lawn', 0.50, 0.51, 'Central circular limestone fountain forming the poetic backdrop for an open-air meadow ceremony arch.' ),
				tga_build_hotspot( 'gr-entrance', 'Entrance', 'West Flagstone Steps', 0.18, 0.58, 'Tiered flagstone arrival staircase bordered by manicured boxwood hedges and aromatic rose parterres.' ),
				tga_build_hotspot( 'gr-seating', 'Seating', 'East Terrace Seating', 0.80, 0.58, 'Sun-dappled limestone steps and lawn rows dressed with French oak cross-back chairs and linen cushions.' ),
				tga_build_hotspot( 'gr-lighting', 'Lighting', 'Festoon & Twilight Canopy', 0.22, 0.24, 'Overhead warm amber string-light rigging and discreet architectural tree uplighting for twilight dining.' ),
				tga_build_hotspot( 'gr-dining', 'Dining', 'Reflecting Pool Dining', 0.94, 0.54, 'Waterside promenade along the reflecting basin styled for al fresco banquet tables with raw silk runners.' ),
				tga_build_hotspot( 'gr-decorations', 'Decorations', 'Rose Parterres & Topiary', 0.37, 0.58, 'Heirloom English roses, trailing jasmine, and sculptural specimen foliage framing every garden sightline.' ),
			),
		),
		array(
			'slug'             => 'modern-minimal',
			'title'            => 'Modern Minimal',
			'category_group'   => 'contemporary-ethereal',
			'venue_name'       => 'Glass Vault Sculpture Atrium',
			'mood'             => 'Sculptural, Gallery-Clean, Contemporary',
			'venue_fit'        => 'Art Museums, Glass Pavilions & Architectural Lofts',
			'palette'          => array( '#FAF7F2', '#D8CFC2', '#1C1716' ),
			'palette_names'    => 'Alabaster · Travertine · Espresso Ink',
			'description'      => 'Monochromatic floral gestures of phalaenopsis orchids and calla lilies rising from carved travertine plinths, framed by clean architectural lines and museum lighting.',
			'experience_desc'  => 'Design direction: a restrained modern stage, sculptural white florals, considered ambient lighting, and elegant lounge and dining furniture in a glass pavilion.',
			'details'          => array(
				'Custom monolithic stone & brushed steel bar structures',
				'Minimalist blind-debossed stationery suite',
				'Precision architectural pin-spotting & ambient soundscapes',
			),
			'preview_image'    => $img_base . 'theme-modern-minimal.jpg',
			'image_alt'        => 'Modern Minimal theme with sculptural white orchids and travertine plinths',
			'panorama_src'     => $pano_base . 'modern-minimal.jpg',
			'initial_yaw'      => 180,
			'initial_pitch'    => 4,
			'use_placeholder'  => false,
			'hotspots'         => array(
				tga_build_hotspot( 'mm-stage', 'Stage', 'Architectural Vista Stage', 0.50, 0.50, 'Clean open horizon framed by twin monumental columns and low travertine plinths for contemporary vows.' ),
				tga_build_hotspot( 'mm-entrance', 'Entrance', 'Glass Pavilion Portal', 0.95, 0.56, 'Floor-to-ceiling architectural glass doors welcoming guests from the private valet forecourt.' ),
				tga_build_hotspot( 'mm-seating', 'Seating', 'West Colonnade Lounge', 0.09, 0.58, 'Sculptural stone seating vignettes and bouclé lounges aligned along the minimalist glass facade.' ),
				tga_build_hotspot( 'mm-lighting', 'Lighting', 'Vaulted Skylight Grid', 0.50, 0.16, 'Sweeping curved steel-and-glass skylight truss engineered for precision architectural pin-spotting at dusk.' ),
				tga_build_hotspot( 'mm-dining', 'Dining', 'Slate Plaza Banquet', 0.50, 0.72, 'Radial honed-slate terrace accommodating monolithic matte-black and alabaster dining tables.' ),
				tga_build_hotspot( 'mm-decorations', 'Decorations', 'Monolithic Floral Plinths', 0.74, 0.52, 'Single-variety white phalaenopsis orchids and sculptural greenery anchored directly in architectural stone.' ),
			),
		),
		array(
			'slug'             => 'beach-paradise',
			'title'            => 'Beach Paradise',
			'category_group'   => 'botanical-coastal',
			'venue_name'       => 'Golden Horizon Shoreline',
			'mood'             => 'Breezy, Horizon-Lit, Effortless',
			'venue_fit'        => 'Amalfi Cliffside Terraces, Private Coves & Riviera Villas',
			'palette'          => array( '#FAF7F2', '#DFCCA8', '#7B8F99' ),
			'palette_names'    => 'Sea Salt Ivory · Warm Sand · Coastal Slate',
			'description'      => 'Billowing Belgian linen canopies framing open ocean vistas, paired with driftwood textures, crisp white blooms, and lantern-lit sand pathways at dusk.',
			'experience_desc'  => 'Design direction: a natural timber ceremony arch, ivory florals, a petal-lined aisle, discreet guest seating, and warm sunset light beside the water.',
			'details'          => array(
				'Open-air sunset ceremony overlooking the water',
				'Woven rattan & bleached teak dining seating',
				'Coastal seafood tasting bar & barefoot lounge terrace',
			),
			'preview_image'    => $img_base . 'theme-beach-paradise.jpg',
			'image_alt'        => 'Beach Paradise coastal cliffside reception at sunset with ivory linen canopy',
			'panorama_src'     => $pano_base . 'beach-paradise.jpg',
			'initial_yaw'      => 215,
			'initial_pitch'    => 2,
			'use_placeholder'  => false,
			'hotspots'         => array(
				tga_build_hotspot( 'bp-stage', 'Stage', 'Ocean Horizon Altar', 0.60, 0.50, 'Breezy Belgian-linen pergola oriented directly toward the glowing horizon and breaking surf.' ),
				tga_build_hotspot( 'bp-entrance', 'Entrance', 'Coastal Dune Arrival', 0.12, 0.53, 'Woven sisal aisle descending from the vegetated coastal dunes onto the private beachfront cove.' ),
				tga_build_hotspot( 'bp-seating', 'Seating', 'Sand Terrace Seating', 0.34, 0.62, 'Bleached teak chairs with ivory linen cushions arranged in curved rows facing the tide.' ),
				tga_build_hotspot( 'bp-lighting', 'Lighting', 'Golden Sky & Lanterns', 0.60, 0.26, 'Luminous twilight sky complemented by wind-shielded glass hurricanes and shoreline fire bowls.' ),
				tga_build_hotspot( 'bp-dining', 'Dining', 'Shoreline Banquet Deck', 0.85, 0.63, 'Elevated coastal hardwood dining deck featuring raw-bar stations and ceramic vessel place settings.' ),
				tga_build_hotspot( 'bp-decorations', 'Decorations', 'Fringed Parasols & Florals', 0.48, 0.55, 'Lace coastal parasols, sculptural driftwood accents, and airy white garden roses.' ),
			),
		),
		array(
			'slug'             => 'fairytale',
			'title'            => 'Fairytale',
			'category_group'   => 'contemporary-ethereal',
			'venue_name'       => 'Candlelit Conservatory Hall',
			'mood'             => 'Ethereal, Enchanted, Luminous',
			'venue_fit'        => 'Glass Conservatories, Woodland Estates & Château Grounds',
			'palette'          => array( '#EFE7DA', '#C6A86E', '#5E3D45' ),
			'palette_names'    => 'Moonlight Champagne · Warm Starlight · Plum Rose',
			'description'      => 'Suspended clouds of baby’s breath and sweet peas beneath canopies of thousands of warm micro-lights, casting an otherworldly glow across mirrored tabletops.',
			'experience_desc'  => 'Design direction: an illuminated floral stage, layered garden roses, candlelit tables, and refined seating beneath a softly lit glasshouse canopy.',
			'details'          => array(
				'Overhead floral canopy with cascading crystal droplets',
				'Custom misty twilight entrance & harpist serenade',
				'Soft pearlized calligraphy & tapered glass hurricanes',
			),
			'preview_image'    => $img_base . 'theme-fairytale.jpg',
			'image_alt'        => 'Fairytale glass conservatory reception glowing with warm fairy lights and floating florals',
			'panorama_src'     => $pano_base . 'fairytale.jpg',
			'initial_yaw'      => 330,
			'initial_pitch'    => 2,
			'use_placeholder'  => false,
			'hotspots'         => array(
				tga_build_hotspot( 'ft-stage', 'Stage', 'Illuminated Sweetheart Stage', 0.92, 0.54, 'Warm fairy-lit curtain backdrop framing the elevated sweetheart head table and lush floral runner.' ),
				tga_build_hotspot( 'ft-entrance', 'Entrance', 'Grand Timber Doors', 0.34, 0.55, 'Twin bespoke timber double doors flanked by stone arches for a dramatic candlelit grand entrance.' ),
				tga_build_hotspot( 'ft-seating', 'Seating', 'Draped Guest Seating', 0.14, 0.58, 'Ivory-draped timber banquet chairs and cozy fireside vignettes encouraging intimate conversation.' ),
				tga_build_hotspot( 'ft-lighting', 'Lighting', 'Starburst Crystal Chandeliers', 0.60, 0.34, 'Series of warm-glowing crystal chandeliers casting delicate radial light patterns across the vaulted ceiling.' ),
				tga_build_hotspot( 'ft-dining', 'Dining', 'Candlelit Banquet Tables', 0.65, 0.58, 'Long communal tables dressed with flowing chiffon runners, floral centerpieces, and timber service bar.' ),
				tga_build_hotspot( 'ft-decorations', 'Decorations', 'Stone Hearth & Florals', 0.44, 0.55, 'Artisan stone hearth fireplace, antique mirrors, and warm botanical garlands encircling the hall.' ),
			),
		),
		array(
			'slug'             => 'traditional-grandeur',
			'title'            => 'Traditional Grandeur',
			'category_group'   => 'palatial-heritage',
			'venue_name'       => 'Royal Baroque Courtyard',
			'mood'             => 'Ceremonial, Heritage, Majestic',
			'venue_fit'        => 'Heritage Palaces, Grand Courtyards & Historic Temples',
			'palette'          => array( '#FAF7F2', '#6C2E39', '#B3873E' ),
			'palette_names'    => 'Warm Sandstone · Royal Crimson · Burnished Gold',
			'description'      => 'Honoring timeless cultural rituals through hand-carved mandaps, fragrant mogra and damask rose garlands, hammered brass urlis, and ceremonial processions.',
			'experience_desc'  => 'Design direction: a richly flowered mandap, traditional textiles, ornate seating, and warm layered lighting in a palatial Indo-European hall.',
			'details'          => array(
				'Bespoke heritage architectural mandap or canopy',
				'Hand-loomed silk textiles & antique brass lanterns',
				'Traditional acoustic ensembles & royal feast service',
			),
			'preview_image'    => $img_base . 'theme-royal-elegance.jpg',
			'image_alt'        => 'Empty palace ballroom styled with chandeliers and floral ceremony decor',
			'panorama_src'     => $pano_base . 'traditional-grandeur.jpg',
			'initial_yaw'      => 215,
			'initial_pitch'    => 4,
			'use_placeholder'  => true,
			'hotspots'         => array(
				tga_build_hotspot( 'tg-stage', 'Stage', 'Crown Gate Heritage Stage', 0.60, 0.46, 'Ornate crowned palace gateway serving as the monumental ceremonial mandap and royal stage focal point.' ),
				tga_build_hotspot( 'tg-entrance', 'Entrance', 'West Arcade Processional', 0.11, 0.51, 'Grand arched palace portal welcoming royal processions, brass bands, and candlelit guest arrivals.' ),
				tga_build_hotspot( 'tg-seating', 'Seating', 'Balustrade Amphitheater', 0.37, 0.56, 'Ceremonial courtyard seating flanking the central processional aisle beside carved stone balustrades.' ),
				tga_build_hotspot( 'tg-lighting', 'Lighting', 'Golden Lantern Colonnade', 0.68, 0.52, 'Warm perimeter balustrade lanterns and architectural facade uplighting illuminating the entire courtyard.' ),
				tga_build_hotspot( 'tg-dining', 'Dining', 'Royal Courtyard Banquet', 0.50, 0.72, 'Open-air imperial banquet quadrangle dressed in crimson silk, burnished brass chargers, and candelabra.' ),
				tga_build_hotspot( 'tg-decorations', 'Decorations', 'Sandstone Pavilions & Pools', 0.88, 0.48, 'Twin carved sandstone pavilions, reflecting water basins, and fragrant rose and jasmine floral garlands.' ),
			),
		),
	);
}

/**
 * Default Gallery showcase items used before client uploads custom gallery items.
 *
 * @return array<int, array<string, mixed>>
 */
function tga_get_default_gallery_items(): array {
	$base = TGA_THEME_URI . '/assets/images/';
	return array(
		array(
			'title'     => 'Limestone Rose Arch',
			'category'  => 'Ceremonies',
			'caption'   => 'Villa ceremony aisle dressed with ivory garden roses in golden-hour light.',
			'image_url' => $base . 'event-wedding.jpg',
			'featured'  => true,
		),
		array(
			'title'     => 'Palatial Chandelier Hall',
			'category'  => 'Receptions',
			'caption'   => 'Gilded ceiling medallions illuminated above formal banquet seating.',
			'image_url' => $base . 'theme-royal-elegance.jpg',
			'featured'  => true,
		),
		array(
			'title'     => 'Atelier Drafting Desk',
			'category'  => 'Florals & Design',
			'caption'   => 'Hand-torn cotton stationery, floor plans, silk ribbons, and wax seals.',
			'image_url' => $base . 'atelier-design.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Candlelit Engagement Salon',
			'category'  => 'Ceremonies',
			'caption'   => 'Blush and ivory botanical installation framing an intimate salon gathering.',
			'image_url' => $base . 'event-engagement.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Botanical Estate Lawn',
			'category'  => 'Florals & Design',
			'caption'   => 'French oak cross-back seating and delicate silk runners overlooking historic stone.',
			'image_url' => $base . 'theme-garden-romance.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Amalfi Coastal Canopy',
			'category'  => 'Ceremonies',
			'caption'   => 'Belgian linen canopies framed against open coastal horizons at dusk.',
			'image_url' => $base . 'theme-beach-paradise.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Sculptural Orchid Tablescape',
			'category'  => 'Florals & Design',
			'caption'   => 'Monochromatic white orchids anchored in minimal travertine settings.',
			'image_url' => $base . 'theme-modern-minimal.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Glasshouse Twilight Gala',
			'category'  => 'Receptions',
			'caption'   => 'Cascading chandelier glow illuminating a glass conservatory dinner.',
			'image_url' => $base . 'theme-fairytale.jpg',
			'featured'  => false,
		),
		array(
			'title'     => 'Vaulted Candlelit Banquet',
			'category'  => 'Receptions',
			'caption'   => 'Orchids, burgundy botanicals, and tall ivory tapers along long linen tables.',
			'image_url' => $base . 'event-reception.jpg',
			'featured'  => false,
		),
	);
}

/**
 * Retrieve design customization select options for both 360 viewer and Enquiry form.
 *
 * @return array<string, array<int, array<string, string>>>
 */
function tga_get_design_customization_options(): array {
	return array(
		'flowerColors' => array(
			array( 'value' => 'ivory-champagne', 'label' => __( 'Ivory and white', 'the-grand-affair' ) ),
			array( 'value' => 'blush-ivory', 'label' => __( 'Blush pink', 'the-grand-affair' ) ),
			array( 'value' => 'burgundy-ivory', 'label' => __( 'Maroon and red', 'the-grand-affair' ) ),
			array( 'value' => 'yellow-orange', 'label' => __( 'Yellow and orange', 'the-grand-affair' ) ),
			array( 'value' => 'seasonal', 'label' => __( 'Seasonal palette', 'the-grand-affair' ) ),
		),
		'lighting'     => array(
			array( 'value' => 'candlelit', 'label' => __( 'Warm golden lighting', 'the-grand-affair' ) ),
			array( 'value' => 'amber', 'label' => __( 'Soft romantic lighting', 'the-grand-affair' ) ),
			array( 'value' => 'daylight', 'label' => __( 'Bright elegant lighting', 'the-grand-affair' ) ),
			array( 'value' => 'twilight', 'label' => __( 'Blue-hour twilight', 'the-grand-affair' ) ),
		),
		'decor'        => array(
			array( 'value' => 'mandap', 'label' => __( 'Stage / Mandap', 'the-grand-affair' ) ),
			array( 'value' => 'floral-arch', 'label' => __( 'Floral arrangements', 'the-grand-affair' ) ),
			array( 'value' => 'floral-aisle', 'label' => __( 'Entrance', 'the-grand-affair' ) ),
			array( 'value' => 'seating', 'label' => __( 'Seating', 'the-grand-affair' ) ),
			array( 'value' => 'tablescape', 'label' => __( 'Dining', 'the-grand-affair' ) ),
			array( 'value' => 'chandelier', 'label' => __( 'Lighting', 'the-grand-affair' ) ),
		),
	);
}
