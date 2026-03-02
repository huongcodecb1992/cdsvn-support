<?php
/**
 * CDSVN Support - Admin Settings Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Handle form submission
if ( isset( $_POST['cdsvn_support_save'] ) && check_admin_referer( 'cdsvn_support_nonce', 'cdsvn_support_nonce_field' ) ) {

	// Save settings
	$settings = array(
		'enabled' => isset( $_POST['cdsvn_enabled'] ) ? '1' : '0',
		'bg_color' => sanitize_hex_color( $_POST['cdsvn_bg_color'] ?? '#239964' ),
		'position' => in_array( $_POST['cdsvn_position'] ?? 'right', array( 'left', 'right' ) ) ? $_POST['cdsvn_position'] : 'right',
	);
	update_option( 'cdsvn_support_settings', $settings );

	// Save buttons
	$buttons = array();
	if ( isset( $_POST['cdsvn_buttons'] ) && is_array( $_POST['cdsvn_buttons'] ) ) {
		foreach ( $_POST['cdsvn_buttons'] as $index => $btn ) {
			$buttons[] = array(
				'title' => sanitize_text_field( $btn['title'] ?? '' ),
				'url' => esc_url_raw( $btn['url'] ?? '' ),
				'icon_url' => esc_url_raw( $btn['icon_url'] ?? '' ),
				'animate' => isset( $btn['animate'] ) ? '1' : '0',
				'order' => intval( $index ),
			);
		}
	}
	update_option( 'cdsvn_support_buttons', $buttons );

	echo '<div class="notice notice-success is-dismissible"><p><strong>Đã lưu cài đặt thành công!</strong></p></div>';
}

$settings = get_option( 'cdsvn_support_settings', array(
	'enabled' => '1',
	'bg_color' => '#239964',
	'position' => 'right',
) );

$buttons = get_option( 'cdsvn_support_buttons', array() );
?>

<div class="wrap cdsvn-support-admin">
	<h1>
		<span class="dashicons dashicons-format-chat"
			style="font-size: 28px; margin-right: 8px; color: <?php echo esc_attr( $settings['bg_color'] ); ?>;"></span>
		CDSVN Support - Hỗ trợ trực tuyến
	</h1>
	<p class="description">Quản lý các nút hỗ trợ trực tuyến dạng sticky hiển thị trên website.</p>

	<form method="post" action="">
		<?php wp_nonce_field( 'cdsvn_support_nonce', 'cdsvn_support_nonce_field' ); ?>

		<!-- General Settings -->
		<div class="cdsvn-admin-card">
			<h2 class="cdsvn-admin-card__title">
				<span class="dashicons dashicons-admin-generic"></span>
				Cài đặt chung
			</h2>
			<table class="form-table">
				<tr>
					<th scope="row">Kích hoạt</th>
					<td>
						<label class="cdsvn-toggle">
							<input type="checkbox" name="cdsvn_enabled" value="1" <?php checked( $settings['enabled'] ?? '1', '1' ); ?>>
							<span class="cdsvn-toggle__slider"></span>
							<span class="cdsvn-toggle__label">Hiển thị nút hỗ trợ trên website</span>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Màu nền</th>
					<td>
						<input type="text" name="cdsvn_bg_color" class="cdsvn-color-picker"
							value="<?php echo esc_attr( $settings['bg_color'] ?? '#239964' ); ?>"
							data-default-color="#239964">
					</td>
				</tr>
				<tr>
					<th scope="row">Vị trí</th>
					<td>
						<select name="cdsvn_position" class="regular-text">
							<option value="right" <?php selected( $settings['position'] ?? 'right', 'right' ); ?>>Bên
								phải</option>
							<option value="left" <?php selected( $settings['position'] ?? 'right', 'left' ); ?>>Bên
								trái</option>
						</select>
					</td>
				</tr>
			</table>
		</div>

		<!-- Buttons Repeater -->
		<div class="cdsvn-admin-card">
			<h2 class="cdsvn-admin-card__title">
				<span class="dashicons dashicons-list-view"></span>
				Danh sách nút hỗ trợ
			</h2>
			<p class="description" style="margin-bottom: 16px;">Kéo thả để sắp xếp thứ tự. Nhấn vào ảnh icon để chọn ảnh
				từ thư viện Media.</p>

			<div id="cdsvn-buttons-list" class="cdsvn-buttons-list">
				<?php if ( ! empty( $buttons ) ) : ?>
					<?php foreach ( $buttons as $index => $button ) : ?>
						<div class="cdsvn-button-item" data-index="<?php echo $index; ?>">
							<div class="cdsvn-button-item__handle">
								<span class="dashicons dashicons-menu"></span>
							</div>
							<div class="cdsvn-button-item__content">
								<div class="cdsvn-button-item__row">
									<div class="cdsvn-button-item__icon-upload">
										<input type="hidden" name="cdsvn_buttons[<?php echo $index; ?>][icon_url]"
											class="cdsvn-icon-url" value="<?php echo esc_attr( $button['icon_url'] ?? '' ); ?>">
										<div class="cdsvn-icon-preview" title="Nhấn để chọn icon">
											<?php if ( ! empty( $button['icon_url'] ) ) : ?>
												<img src="<?php echo esc_url( $button['icon_url'] ); ?>" alt="Icon">
											<?php else : ?>
												<span class="dashicons dashicons-plus-alt2"></span>
											<?php endif; ?>
										</div>
										<button type="button" class="cdsvn-icon-remove button-link"
											style="<?php echo empty( $button['icon_url'] ) ? 'display:none;' : ''; ?>">
											<span class="dashicons dashicons-dismiss"></span>
										</button>
									</div>
									<div class="cdsvn-button-item__fields">
										<div class="cdsvn-field-row">
											<input type="text" name="cdsvn_buttons[<?php echo $index; ?>][title]"
												class="regular-text" value="<?php echo esc_attr( $button['title'] ?? '' ); ?>"
												placeholder="Tiêu đề (vd: Facebook, Zalo, Hotline)">
										</div>
										<div class="cdsvn-field-row">
											<input type="url" name="cdsvn_buttons[<?php echo $index; ?>][url]"
												class="regular-text cdsvn-url-input"
												value="<?php echo esc_attr( $button['url'] ?? '' ); ?>"
												placeholder="URL (vd: https://m.me/xxx, tel:xxx)">
										</div>
										<div class="cdsvn-field-row">
											<label class="cdsvn-checkbox">
												<input type="checkbox" name="cdsvn_buttons[<?php echo $index; ?>][animate]"
													value="1" <?php checked( $button['animate'] ?? '0', '1' ); ?>>
												<span>Hiệu ứng rung (shake animation)</span>
											</label>
										</div>
									</div>
								</div>
							</div>
							<div class="cdsvn-button-item__actions">
								<button type="button" class="cdsvn-button-remove button-link" title="Xóa">
									<span class="dashicons dashicons-trash"></span>
								</button>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<button type="button" id="cdsvn-add-button" class="button button-secondary">
				<span class="dashicons dashicons-plus-alt2" style="vertical-align: middle; margin-right: 4px;"></span>
				Thêm nút hỗ trợ mới
			</button>
		</div>

		<!-- Save -->
		<p class="submit">
			<button type="submit" name="cdsvn_support_save" class="button button-primary button-hero">
				<span class="dashicons dashicons-saved" style="vertical-align: middle; margin-right: 4px;"></span>
				Lưu cài đặt
			</button>
		</p>
	</form>
</div>

<!-- Template for new button item -->
<script type="text/html" id="tmpl-cdsvn-button-item">
	<div class="cdsvn-button-item" data-index="{{data.index}}">
		<div class="cdsvn-button-item__handle">
			<span class="dashicons dashicons-menu"></span>
		</div>
		<div class="cdsvn-button-item__content">
			<div class="cdsvn-button-item__row">
				<div class="cdsvn-button-item__icon-upload">
					<input type="hidden"
						   name="cdsvn_buttons[{{data.index}}][icon_url]"
						   class="cdsvn-icon-url"
						   value="">
					<div class="cdsvn-icon-preview" title="Nhấn để chọn icon">
						<span class="dashicons dashicons-plus-alt2"></span>
					</div>
					<button type="button" class="cdsvn-icon-remove button-link" style="display:none;">
						<span class="dashicons dashicons-dismiss"></span>
					</button>
				</div>
				<div class="cdsvn-button-item__fields">
					<div class="cdsvn-field-row">
						<input type="text"
							   name="cdsvn_buttons[{{data.index}}][title]"
							   class="regular-text"
							   value=""
							   placeholder="Tiêu đề (vd: Facebook, Zalo, Hotline)">
					</div>
					<div class="cdsvn-field-row">
						<input type="url"
							   name="cdsvn_buttons[{{data.index}}][url]"
							   class="regular-text cdsvn-url-input"
							   value=""
							   placeholder="URL (vd: https://m.me/xxx, tel:xxx)">
					</div>
					<div class="cdsvn-field-row">
						<label class="cdsvn-checkbox">
							<input type="checkbox"
								   name="cdsvn_buttons[{{data.index}}][animate]"
								   value="1">
							<span>Hiệu ứng rung (shake animation)</span>
						</label>
					</div>
				</div>
			</div>
		</div>
		<div class="cdsvn-button-item__actions">
			<button type="button" class="cdsvn-button-remove button-link" title="Xóa">
				<span class="dashicons dashicons-trash"></span>
			</button>
		</div>
	</div>
</script>