<?php
/**
 * Hand-over from the separate "RAR Woo Advance Payment Gateway" plugin.
 *
 * - While it is still active it keeps running and the built-in Payments module stays off,
 *   so the two never load together.
 * - Its uninstall routine deletes the gateway settings that the module now uses. They are
 *   put back at once, so the old plugin can be deleted safely.
 *
 * @package RAR_Woo_Cart_Checkout
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RAR_WCC_Legacy {

	private const OLD_MAIN_FILE = 'rar-woo-advance-payment.php';
	private const KEEP          = array( 'woocommerce_rar_advance_payment_settings', 'rar_wap_version' );

	/** @var array<string,mixed> */
	private static $kept = array();

	/** @var bool */
	private static $uninstalling = false;

	public static function init() {
		add_action( 'pre_uninstall_plugin', array( __CLASS__, 'start' ) );
		add_action( 'delete_option', array( __CLASS__, 'remember' ) );
		add_action( 'deleted_option', array( __CLASS__, 'restore' ) );
		if ( self::old_plugin_active() ) {
			add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
		}
	}

	/** True when the separate plugin was loaded in this request. */
	public static function old_plugin_active() {
		return defined( 'RAR_WAP_FILE' ) && RAR_WCC_FILE !== RAR_WAP_FILE;
	}

	public static function start( $plugin ) {
		self::$uninstalling = self::OLD_MAIN_FILE === basename( (string) $plugin );
	}

	public static function remember( $option ) {
		if ( self::$uninstalling && in_array( $option, self::KEEP, true ) ) {
			self::$kept[ $option ] = get_option( $option );
		}
	}

	public static function restore( $option ) {
		if ( ! array_key_exists( $option, self::$kept ) ) {
			return;
		}
		$value = self::$kept[ $option ];
		unset( self::$kept[ $option ] );
		if ( false !== $value ) {
			add_option( $option, $value );
		}
	}

	public static function notice() {
		if ( ! current_user_can( 'deactivate_plugins' ) ) {
			return;
		}
		$plugin = plugin_basename( RAR_WAP_FILE );
		$url    = wp_nonce_url( admin_url( 'plugins.php?action=deactivate&plugin=' . rawurlencode( $plugin ) ), 'deactivate-plugin_' . $plugin );
		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'RAR Checkout & Payment', 'rar-woo-cart-checkout' ) . '</strong> '
			. esc_html__( 'now includes the Advance Payment gateway. Deactivate the old separate plugin; your settings and orders stay as they are.', 'rar-woo-cart-checkout' )
			. '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Deactivate old plugin', 'rar-woo-cart-checkout' ) . '</a></p></div>';
	}
}
