<?php
/**
 * Curated Gallery Grid & Filter Partial.
 *
 * Displays categories dynamically from `tga_gallery` items & taxonomy terms,
 * supporting both photography and self-hosted videos with interactive lightbox.
 *
 * @package TheGrandAffair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items      = tga_get_gallery_items();
$categories = array();
foreach ( $items as $item ) {
	if ( ! empty( $item['category'] ) && ! in_array( $item['category'], $categories, true ) ) {
		$categories[] = $item['category'];
	}
}
?>
<div class="tga-gallery-module" data-tga-gallery-module>
	<?php if ( count( $categories ) > 1 ) : ?>
		<div class="themes-filter" role="group" aria-label="<?php esc_attr_e( 'Filter gallery by category', 'the-grand-affair' ); ?>">
			<button type="button" class="themes-filter__btn is-active" data-tga-gallery-filter="all">
				<?php esc_html_e( 'All Archive', 'the-grand-affair' ); ?>
			</button>
			<?php foreach ( $categories as $cat ) : ?>
				<button type="button" class="themes-filter__btn" data-tga-gallery-filter="<?php echo esc_attr( sanitize_title( $cat ) ); ?>">
					<?php echo esc_html( $cat ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="gallery-grid">
		<?php foreach ( $items as $idx => $item ) : ?>
			<?php
			$cat_slug   = sanitize_title( (string) $item['category'] );
			$is_video   = 'video' === ( $item['media_type'] ?? 'image' ) && ! empty( $item['video_url'] );
			$is_feature = ! empty( $item['featured'] );
			?>
			<article
				class="gallery-card reveal <?php echo $is_feature ? 'gallery-card--featured' : ''; ?>"
				data-reveal
				data-tga-gallery-item
				data-category="<?php echo esc_attr( $cat_slug ); ?>"
			>
				<button
					type="button"
					class="gallery-card__trigger"
					data-tga-lightbox-open
					data-media-type="<?php echo $is_video ? 'video' : 'image'; ?>"
					data-src="<?php echo esc_url( $is_video ? $item['video_url'] : $item['image_url'] ); ?>"
					data-category="<?php echo esc_attr( $item['category'] ); ?>"
					data-title="<?php echo esc_attr( $item['title'] ); ?>"
					data-caption="<?php echo esc_attr( $item['caption'] ); ?>"
				>
					<div class="editorial-frame gallery-card__media">
						<?php if ( $is_video ) : ?>
							<video src="<?php echo esc_url( $item['video_url'] ); ?>" muted playsinline loop preload="metadata"></video>
							<span class="gallery-card__badge"><?php esc_html_e( 'Film', 'the-grand-affair' ); ?></span>
						<?php elseif ( ! empty( $item['image_url'] ) ) : ?>
							<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
						<?php endif; ?>
						<?php if ( $is_feature && ! $is_video ) : ?>
							<span class="gallery-card__badge"><?php esc_html_e( 'Featured', 'the-grand-affair' ); ?></span>
						<?php endif; ?>
					</div>
					<div class="gallery-card__meta">
						<span class="gallery-card__cat"><?php echo esc_html( $item['category'] ); ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['caption'] ) ) : ?>
							<p><?php echo esc_html( $item['caption'] ); ?></p>
						<?php endif; ?>
					</div>
				</button>
			</article>
		<?php endforeach; ?>
	</div>
</div>
