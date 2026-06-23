<?php //phpcs:ignore

if ( ! class_exists( 'Ingenius_Tracking_Paypal_Public' ) ) {
	/**
	 * Public class for Ingenius Tracking Paypal plugin.
	 *
	 * @package Ingenius_Tracking_Paypal
	 */
	class Ingenius_Tracking_Paypal_Public {

		/**
		 * FunnelKit PayPal card fields script handle.
		 */
		private const FUNNELKIT_CARD_FIELDS_HANDLE = 'fkwcppcp-card-fields';

		/**
		 * FunnelKit placeholders patch script handle.
		 */
		private const FUNNELKIT_PLACEHOLDERS_HANDLE = 'ingenius-tracking-paypal-funnelkit-card-fields-placeholders';

		/**
		 * The ID of this plugin.
		 *
		 * @var string
		 */
		private $plugin_name;

		/**
		 * The version of this plugin.
		 *
		 * @var string
		 */
		private $version;

		/**
		 * Initialize the class and set its properties.
		 *
		 * @param string $plugin_name The name of this plugin.
		 * @param string $version     The version of this plugin.
		 */
		public function __construct( $plugin_name, $version ) {
			$this->plugin_name = $plugin_name;
			$this->version     = $version;
		}

		/**
		 * Register the public JavaScript.
		 */
		public function enqueue_scripts() {
			if ( ! wp_script_is( self::FUNNELKIT_CARD_FIELDS_HANDLE, 'enqueued' ) ) {
				return;
			}

			wp_register_script(
				self::FUNNELKIT_PLACEHOLDERS_HANDLE,
				plugin_dir_url( __FILE__ ) . 'js/funnelkit-card-fields-placeholders.js',
				array(),
				$this->version,
				true
			);

			wp_localize_script(
				self::FUNNELKIT_PLACEHOLDERS_HANDLE,
				'itpFunnelKitCardFields',
				array(
					'placeholders' => array(
						'number' => __( 'Numéro de carte', 'ingenius-tracking-paypal' ),
						'expiry' => __( 'MM / AA', 'ingenius-tracking-paypal' ),
						'cvv'    => __( 'CVV', 'ingenius-tracking-paypal' ),
					),
				)
			);

			wp_enqueue_script( self::FUNNELKIT_PLACEHOLDERS_HANDLE );
			$this->add_script_dependency( self::FUNNELKIT_CARD_FIELDS_HANDLE, self::FUNNELKIT_PLACEHOLDERS_HANDLE );
		}

		/**
		 * Add a script handle as dependency of another already registered script.
		 *
		 * @param string $handle     The dependent script handle.
		 * @param string $dependency The dependency script handle.
		 */
		private function add_script_dependency( $handle, $dependency ) {
			global $wp_scripts;

			if (
				! ( $wp_scripts instanceof WP_Scripts )
				|| empty( $wp_scripts->registered[ $handle ] )
				|| ! isset( $wp_scripts->registered[ $handle ]->deps )
			) {
				return;
			}

			if ( in_array( $dependency, $wp_scripts->registered[ $handle ]->deps, true ) ) {
				return;
			}

			$wp_scripts->registered[ $handle ]->deps[] = $dependency;
		}
	}
}
