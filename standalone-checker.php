<?php
/**
 * Standalone PHP Version Checker
 *
 * Load BEFORE composer autoloader to prevent fatal errors from dependencies.
 *
 * Usage:
 *   if ( ! perdives_check_php_version( __FILE__, '8.1' ) ) {
 *       return;
 *   }
 *
 * @package Perdives\PhpSupportNotices
 */

if ( ! function_exists( 'perdives_check_php_version' ) ) {
	/**
	 * Check PHP version requirement.
	 *
	 * @param string $plugin_file      Main plugin file (__FILE__).
	 * @param string $required_version Required PHP version (e.g., '7.4', '8.1').
	 * @return bool True if supported.
	 */
	function perdives_check_php_version( $plugin_file, $required_version ) {
		$is_supported = version_compare( PHP_VERSION, $required_version, '>=' );

		if ( ! $is_supported ) {
			add_action(
				'admin_notices',
				function () use ( $plugin_file, $required_version ) {
					perdives_display_php_version_notice( $plugin_file, $required_version );
				}
			);
		}

		return $is_supported;
	}
}

if ( ! function_exists( 'perdives_display_php_version_notice' ) ) {
	/**
	 * Display admin notice for unsupported PHP version.
	 *
	 * @param string $plugin_file      Plugin file path.
	 * @param string $required_version Required PHP version.
	 */
	function perdives_display_php_version_notice( $plugin_file, $required_version ) {
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_data = get_plugin_data( $plugin_file, false, false );
		$plugin_name = ! empty( $plugin_data['Name'] ) ? $plugin_data['Name'] : 'This plugin';

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			wp_kses_post(
				sprintf(
					/* translators: 1: Plugin name, 2: Required PHP version, 3: Current PHP version */
					'<strong>%1$s</strong> requires PHP %2$s or higher. You are running PHP %3$s.',
					esc_html( $plugin_name ),
					esc_html( $required_version ),
					esc_html( PHP_VERSION )
				)
			)
		);
	}
}
