<?php
/**
 * Front Page Template (Homepage Sections Orchestrator).
 *
 * Respects section visibility toggles and custom order managed in Atelier Studio,
 * and seamlessly appends Gutenberg content blocks if added directly on the Home Page.
 *
 * @package TheGrandAffair
 */

get_header();

$opts    = tga_get_options();
$order   = (array) ( $opts['home_section_order'] ?? array( 'hero', 'about', 'events', 'themes', 'experience', 'packages', 'gallery', 'testimonials', 'contact' ) );
$enabled = (array) ( $opts['home_section_enabled'] ?? array() );
?>
<div class="home-page">
	<?php
	foreach ( $order as $section_key ) {
		if ( array_key_exists( $section_key, $enabled ) && ! $enabled[ $section_key ] ) {
			continue;
		}
		get_template_part( 'parts/home/section-' . sanitize_key( $section_key ) );
	}

	if ( is_page() && '' !== trim( get_post_field( 'post_content', get_queried_object_id() ) ) ) :
		?>
		<section class="section">
			<div class="container entry-content">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
