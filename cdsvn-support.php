<?php
/**
 * Plugin Name: CDSVN Support
 * Description: Hiển thị các nút hỗ trợ trực tuyến dạng sticky (Facebook, Zalo, Hotline...) với trang quản trị.
 * Version: 1.0
 * Author: CDSVN
 * Text Domain: cdsvn-support
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CDSVN_SUPPORT_VERSION', '1.0' );
define( 'CDSVN_SUPPORT_PATH', plugin_dir_path( __FILE__ ) );
define( 'CDSVN_SUPPORT_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register admin menu
 */
add_action( 'admin_menu', 'cdsvn_support_admin_menu' );
function cdsvn_support_admin_menu() {
	add_options_page(
		'CDSVN Support',
		'CDSVN Support',
		'manage_options',
		'cdsvn-support',
		'cdsvn_support_admin_page_render'
	);
}

/**
 * Render admin page
 */
function cdsvn_support_admin_page_render() {
	require_once CDSVN_SUPPORT_PATH . 'admin/admin-page.php';
}

/**
 * Enqueue admin scripts and styles
 */
add_action( 'admin_enqueue_scripts', 'cdsvn_support_admin_enqueue' );
function cdsvn_support_admin_enqueue( $hook ) {
	if ( $hook !== 'settings_page_cdsvn-support' ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style(
		'cdsvn-support-admin',
		CDSVN_SUPPORT_URL . 'assets/css/admin.css',
		array(),
		CDSVN_SUPPORT_VERSION
	);
	wp_enqueue_script(
		'cdsvn-support-admin',
		CDSVN_SUPPORT_URL . 'assets/js/admin.js',
		array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ),
		CDSVN_SUPPORT_VERSION,
		true
	);
}

/**
 * Enqueue frontend styles
 */
add_action( 'wp_enqueue_scripts', 'cdsvn_support_frontend_enqueue' );
function cdsvn_support_frontend_enqueue() {
	$settings = get_option( 'cdsvn_support_settings', array() );
	$enabled = isset( $settings['enabled'] ) ? $settings['enabled'] : '1';

	if ( $enabled !== '1' ) {
		return;
	}

	wp_enqueue_style(
		'cdsvn-support-frontend',
		CDSVN_SUPPORT_URL . 'assets/css/frontend.css',
		array(),
		CDSVN_SUPPORT_VERSION
	);
}

/**
 * Render sticky buttons in footer
 */
add_action( 'wp_footer', 'cdsvn_support_render_frontend' );
function cdsvn_support_render_frontend() {
	$settings = get_option( 'cdsvn_support_settings', array() );
	$enabled = isset( $settings['enabled'] ) ? $settings['enabled'] : '1';

	if ( $enabled !== '1' ) {
		return;
	}

	require_once CDSVN_SUPPORT_PATH . 'includes/frontend.php';
	cdsvn_support_render_buttons();
}

/**
 * Set default options on activation
 */
register_activation_hook( __FILE__, 'cdsvn_support_activate' );
function cdsvn_support_activate() {
	$settings = get_option( 'cdsvn_support_settings' );
	if ( $settings === false ) {
		update_option( 'cdsvn_support_settings', array(
			'enabled' => '1',
			'bg_color' => '#239964',
			'position' => 'right',
		) );
	}

	$buttons = get_option( 'cdsvn_support_buttons' );
	if ( $buttons === false ) {
		update_option( 'cdsvn_support_buttons', array(
			array(
				'title' => 'Facebook',
				'url' => 'https://m.me/',
				'icon_url' => '',
				'animate' => '0',
				'order' => 0,
			),
			array(
				'title' => 'Zalo',
				'url' => 'https://zalo.me/',
				'icon_url' => '',
				'animate' => '0',
				'order' => 1,
			),
			array(
				'title' => 'Hotline',
				'url' => 'tel:',
				'icon_url' => '',
				'animate' => '1',
				'order' => 2,
			),
		) );
	}
}
