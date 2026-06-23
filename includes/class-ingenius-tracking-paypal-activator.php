<?php

if ( ! class_exists( 'Ingenius_Tracking_Paypal_Activator' ) ) {
	class Ingenius_Tracking_Paypal_Activator {

		/**
		 * Check if WooCommerce and a supported PayPal gateway are enabled.
		 */
		public static function activate() {
			if ( ! is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
				deactivate_plugins( plugin_basename( __FILE__ ) );
				wp_die( sprintf( __( '<b>%s</b> requires WooCommerce. Please install and activate WooCommerce.', 'ingenius-tracking-paypal' ), PLUGIN_NAME ) );
			}

			if ( ! self::is_supported_paypal_gateway_active() ) {
				deactivate_plugins( plugin_basename( __FILE__ ) );
				wp_die( sprintf( __( '<b>%s</b> requires WooCommerce PayPal Payments or FunnelKit PayPal. Please install and activate one of them.', 'ingenius-tracking-paypal' ), PLUGIN_NAME ) );
			}
		}

		/**
		 * Check if at least one supported PayPal gateway plugin is active.
		 */
		private static function is_supported_paypal_gateway_active(): bool {
			return is_plugin_active( 'woocommerce-paypal-payments/woocommerce-paypal-payments.php' )
				|| is_plugin_active( 'funnelkit-payment-gateway-paypal-for-woocommerce/funnelkit-paypal.php' );
		}
	}
}
