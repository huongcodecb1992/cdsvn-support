<?php
/**
 * CDSVN Support - Frontend rendering
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the sticky support buttons HTML
 */
function cdsvn_support_render_buttons() {
	$settings = get_option( 'cdsvn_support_settings', array() );
	$buttons = get_option( 'cdsvn_support_buttons', array() );

	if ( empty( $buttons ) ) {
		return;
	}

	$bg_color = isset( $settings['bg_color'] ) ? sanitize_hex_color( $settings['bg_color'] ) : '#239964';
	$position = isset( $settings['position'] ) ? $settings['position'] : 'right';
	$pos_class = $position === 'left' ? 'cdsvn-sticky-buttons--left' : 'cdsvn-sticky-buttons--right';

	// Sort buttons by order
	usort( $buttons, function ( $a, $b ) {
		$order_a = isset( $a['order'] ) ? intval( $a['order'] ) : 0;
		$order_b = isset( $b['order'] ) ? intval( $b['order'] ) : 0;
		return $order_a - $order_b;
	} );

	?>
	<ul class="cdsvn-sticky-buttons <?php echo esc_attr( $pos_class ); ?>"
		style="--cdsvn-support-bg: <?php echo esc_attr( $bg_color ); ?>; background-color: <?php echo esc_attr( $bg_color ); ?>;">
		<?php foreach ( $buttons as $button ) :
			$title = isset( $button['title'] ) ? esc_attr( $button['title'] ) : '';
			$url = isset( $button['url'] ) ? esc_url( $button['url'] ) : '#';
			$icon_url = isset( $button['icon_url'] ) ? esc_url( $button['icon_url'] ) : '';
			$animate = ! empty( $button['animate'] ) && $button['animate'] === '1';
			$item_class = 'cdsvn-sticky-buttons__item';
			if ( $animate ) {
				$item_class .= ' cdsvn-sticky-buttons__item--animate';
			}
			?>
			<li class="<?php echo esc_attr( $item_class ); ?>">
				<a href="<?php echo $url; ?>" title="<?php echo $title; ?>" target="_blank" rel="nofollow">
					<div class="cdsvn-sticky-buttons__item-image">
						<?php if ( $icon_url ) : ?>
							<img width="28" height="28" src="<?php echo $icon_url; ?>" alt="<?php echo $title; ?>" loading="lazy"
								decoding="async" title="<?php echo $title; ?>">
						<?php else : ?>
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
								<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
							</svg>
						<?php endif; ?>
					</div>
					<span class="cdsvn-sticky-buttons__item-text">
						<?php echo esc_html( $title ); ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
