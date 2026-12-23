<?php
/**
 * Payments module: advance / full payment gateway.
 *
 * Was the separate plugin "RAR Woo Advance Payment Gateway" (up to v2.1.0). It keeps the
 * same gateway ID (rar_advance_payment), settings, order meta, REST routes and helper
 * functions, so existing orders and integrations continue to work.
 *
 * Loaded on plugins_loaded, and only when the old separate plugin is not active.
 *
 * @package RAR_Woo_Advance_Payment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RAR_WAP_VERSION', RAR_WCC_VERSION );
define( 'RAR_WAP_FILE', RAR_WCC_FILE );
define( 'RAR_WAP_DIR', RAR_WCC_DIR . 'payment/' );
define( 'RAR_WAP_URL', RAR_WCC_URL . 'payment/' );
define( 'RAR_WAP_MENU_PARENT', 'rar-wcc-dashboard' );

if ( ! function_exists( 'rar_wap_settings_url' ) ) {
	/**
	 * Back-compat helper (v1.x).
	 */
	function rar_wap_settings_url() {
		return admin_url( 'admin.php?page=wc-settings&tab=checkout&section=rar_advance_payment' );
	}
}

foreach ( array( 'i18n', 'order', 'query', 'emails', 'gateway', 'plugin', 'admin', 'dashboard', 'display', 'proofs', 'automation', 'rest', 'privacy', 'blocks-loader' ) as $rar_wap_file ) {
	require_once RAR_WAP_DIR . 'includes/class-rar-wap-' . $rar_wap_file . '.php';
}
unset( $rar_wap_file );

RAR_WAP_Plugin::init();

if ( get_option( 'rar_wap_version' ) !== RAR_WAP_VERSION ) {
	RAR_WAP_Plugin::activate();
}
