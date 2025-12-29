<?php
/**
 * Standalone PHP Version Checker
 *
 * This file can be loaded directly WITHOUT composer autoloader.
 * Include this BEFORE vendor/autoload.php to check PHP version and prevent
 * fatal errors from dependencies that require newer PHP.
 *
 * Usage:
 *   require_once __DIR__ . '/vendor/perdives/php-support-notices-for-wordpress/standalone-checker.php';
 *   if ( ! perdives_check_php_version( 'My Plugin', __DIR__ . '/composer.json' ) ) {
 *       return; // Stop loading
 *   }
 *   require_once __DIR__ . '/vendor/autoload.php';
 *
 * @package Perdives\PhpSupportNotices
 */

if ( ! function_exists( 'perdives_check_php_version' ) ) {
	/**
	 * Check PHP version against composer.json requirement.
	 *
	 * This is a standalone version that doesn't require the autoloader.
	 * Use this BEFORE requiring vendor/autoload.php.
	 *
	 * @param string $plugin_name        Display name of the plugin.
	 * @param string $composer_json_path Absolute path to composer.json file.
	 * @return bool True if PHP version is supported, false otherwise.
	 */
	function perdives_check_php_version( $plugin_name, $composer_json_path ) {
		// Get required PHP version from composer.json.
		$required_version = perdives_get_required_php_version( $composer_json_path );

		if ( ! $required_version ) {
			// Can't determine requirement, assume supported.
			return true;
		}

		// Check if current PHP version meets requirement.
		$is_supported = version_compare( PHP_VERSION, $required_version, '>=' );

		// If not supported, hook admin notice.
		if ( ! $is_supported ) {
			add_action(
				'admin_notices',
				function () use ( $plugin_name, $required_version ) {
					perdives_display_php_version_notice( $plugin_name, $required_version );
				}
			);
		}

		return $is_supported;
	}
}

if ( ! function_exists( 'perdives_get_required_php_version' ) ) {
	/**
	 * Read required PHP version from composer.json.
	 *
	 * @param string $composer_json_path Path to composer.json.
	 * @return string|null Required PHP version or null.
	 */
	function perdives_get_required_php_version( $composer_json_path ) {
		if ( ! file_exists( $composer_json_path ) ) {
			return null;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$composer_data = json_decode( file_get_contents( $composer_json_path ), true );

		if ( ! isset( $composer_data['require']['php'] ) ) {
			return null;
		}

		$constraint = $composer_data['require']['php'];

		// Parse common constraint formats.
		// Examples: ">=8.1", "^8.1", "~8.1", "8.1.*".
		if ( preg_match( '/>=?\s*(\d+\.\d+(?:\.\d+)?)/', $constraint, $matches ) ) {
			return $matches[1];
		}

		if ( preg_match( '/[\^~]\s*(\d+\.\d+(?:\.\d+)?)/', $constraint, $matches ) ) {
			return $matches[1];
		}

		if ( preg_match( '/(\d+\.\d+)\.?\*?/', $constraint, $matches ) ) {
			return $matches[1];
		}

		return null;
	}
}

if ( ! function_exists( 'perdives_display_php_version_notice' ) ) {
	/**
	 * Display WordPress admin notice for unsupported PHP version.
	 *
	 * @param string $plugin_name     Display name of the plugin.
	 * @param string $required_version Required PHP version.
	 */
	function perdives_display_php_version_notice( $plugin_name, $required_version ) {
		$message = sprintf(
			/* translators: 1: Plugin name, 2: Required PHP version, 3: Current PHP version */
			'<strong>%1$s</strong> requires PHP %2$s or higher. You are running PHP %3$s. Please upgrade your PHP version to use this plugin.',
			esc_html( $plugin_name ),
			esc_html( $required_version ),
			esc_html( PHP_VERSION )
		);

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}
}
