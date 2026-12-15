<?php
/**
 * Theme Header Template.
 *
 * Reproduces the responsive fixed transparent-to-solid luxury navbar and
 * numbered editorial mobile drawer while supporting client-editable logo,
 * branding, WordPress menus, and custom CTA destinations.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts           = tga_get_options();
$brand_name     = $opts['brand_name'] ?: get_bloginfo( 'name' );
$monogram       = $opts['brand_monogram'] ?: 'GA';
$tagline        = $opts['brand_tagline'] ?: get_bloginfo( 'description' );
$is_hero_home   = is_front_page() && ! empty( $opts['header_transparent_home'] );
$header_classes = 'navbar ' . ( $is_hero_home ? 'navbar--transparent' : 'navbar--solid' );
$cta_text       = $opts['header_cta_text'] ?: __( 'Inquire', 'the-grand-affair' );
$cta_url        = ! empty( $opts['header_cta_url'] ) ? $opts['header_cta_url'] : tga_get_template_page_url( 'templates/template-contact.php', 'contact' );

// Build menu items once so desktop bar and numbered mobile drawer stay synchronized.
$menu_items = array();
$locations  = get_nav_menu_locations();
if ( ! empty( $locations['primary'] ) ) {
	$raw_items = wp_get_nav_menu_items( (int) $locations['primary'] );
	if ( is_array( $raw_items ) ) {
		foreach ( $raw_items as $item ) {
			if ( 0 === (int) $item->menu_item_parent ) {
				$menu_items[] = array(
					'label' => $item->title,
					'url'   => $item->url,
				);
			}
		}
	}
}

if ( empty( $menu_items ) ) {
	$menu_items = array(
		array( 'label' => __( 'Home', 'the-grand-affair' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'About', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-about.php', 'about' ) ),
		array( 'label' => __( 'Events', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-services.php', 'events' ) ),
		array( 'label' => __( 'Themes', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-themes.php', 'themes' ) ),
		array( 'label' => __( '360° Experience', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-experience.php', 'experience' ) ),
		array( 'label' => __( 'Packages', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-packages.php', 'packages' ) ),
		array( 'label' => __( 'Gallery', 'the-grand-affair' ), 'url' => tga_get_template_page_url( 'templates/template-gallery.php', 'gallery' ) ),
		array( 'label' => __( 'Contact', 'the-grand-affair' ), 'url' => $cta_url ),
	);
}

$current_url = untrailingslashit( set_url_scheme( 'http://' . ( $_SERVER['HTTP_HOST'] ?? '' ) . ( $_SERVER['REQUEST_URI'] ?? '' ) ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text tga-skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'the-grand-affair' ); ?></a>

<div class="app-shell">
	<header class="<?php echo esc_attr( $header_classes ); ?>" data-tga-header data-hero-transparent="<?php echo $is_hero_home ? '1' : '0'; ?>">
		<div class="container navbar__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar__brand" aria-label="<?php echo esc_attr( $brand_name ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$custom_logo_id  = (int) get_theme_mod( 'custom_logo' );
					$custom_logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
					if ( $custom_logo_url ) :
						?>
						<img src="<?php echo esc_url( $custom_logo_url ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" class="navbar__logo-img" />
					<?php endif; ?>
				<?php else : ?>
					<span class="navbar__crest" aria-hidden="true"><?php echo esc_html( $monogram ); ?></span>
				<?php endif; ?>
				<span class="navbar__wordmark"><?php echo esc_html( $brand_name ); ?></span>
			</a>

			<nav class="navbar__nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'the-grand-affair' ); ?>">
				<?php foreach ( $menu_items as $item ) : ?>
					<?php
					$item_norm = untrailingslashit( $item['url'] );
					$is_active = ( $item_norm === $current_url ) || ( untrailingslashit( home_url( '/' ) ) === $item_norm && is_front_page() );
					?>
					<a href="<?php echo esc_url( $item['url'] ); ?>" class="navbar__link <?php echo $is_active ? 'navbar__link--active' : ''; ?>">
						<?php echo esc_html( $item['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="navbar__actions">
				<a href="<?php echo esc_url( $cta_url ); ?>" class="navbar__cta">
					<span><?php echo esc_html( $cta_text ); ?></span>
					<?php echo tga_icon( 'arrow-up-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>

				<button
					type="button"
					class="navbar__toggle"
					data-tga-nav-toggle
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Open navigation menu', 'the-grand-affair' ); ?>"
				>
					<span class="tga-icon-menu"><?php echo tga_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="tga-icon-close" style="display:none;"><?php echo tga_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>

		<!-- Editorial Mobile Drawer -->
		<div class="navbar__drawer" data-tga-drawer aria-hidden="true">
			<div class="container navbar__drawer-inner">
				<span class="eyebrow"><?php esc_html_e( 'Atelier Navigation', 'the-grand-affair' ); ?></span>
				<ul class="navbar__drawer-list">
					<?php foreach ( $menu_items as $idx => $item ) : ?>
						<?php
						$item_norm = untrailingslashit( $item['url'] );
						$is_active = ( $item_norm === $current_url ) || ( untrailingslashit( home_url( '/' ) ) === $item_norm && is_front_page() );
						?>
						<li>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="navbar__drawer-link <?php echo $is_active ? 'is-active' : ''; ?>">
								<span class="navbar__drawer-num"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
								<span><?php echo esc_html( $item['label'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="navbar__drawer-footer">
					<p class="navbar__drawer-tagline"><?php echo esc_html( $tagline ); ?></p>
					<div class="navbar__drawer-meta">
						<?php if ( ! empty( $opts['contact_email'] ) ) : ?>
							<a href="mailto:<?php echo esc_attr( $opts['contact_email'] ); ?>"><?php echo esc_html( $opts['contact_email'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $opts['brand_cities'] ) ) : ?>
							<span><?php echo esc_html( $opts['brand_cities'] ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</header>

	<main id="main-content">
