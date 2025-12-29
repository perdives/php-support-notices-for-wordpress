# PHP Support Notices for WordPress

A lightweight Composer package that checks PHP version requirements and displays WordPress admin notices when unsupported.

## Installation

```bash
composer require perdives/php-support-notices-for-wordpress
```

## Usage

Load the standalone checker BEFORE the autoloader to prevent fatal errors from dependencies:

```php
<?php
/**
 * Plugin Name: My Plugin
 * Requires PHP: 8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check PHP version BEFORE loading autoloader
require_once __DIR__ . '/vendor/perdives/php-support-notices-for-wordpress/standalone-checker.php';

if ( ! perdives_check_php_version( __FILE__, '8.1' ) ) {
    return; // Unsupported - admin notice shown automatically
}

// Safe to load autoloader and dependencies
require_once __DIR__ . '/vendor/autoload.php';

// Initialize plugin
add_action( 'plugins_loaded', 'my_plugin_init' );
```

## How It Works

1. Checks if current PHP version meets requirement
2. Shows admin notice if unsupported
3. Returns `false` to prevent plugin initialization
4. Plugin name auto-detected from WordPress plugin headers

## Admin Notice

Shows when PHP version is unsupported:

> **My Plugin** requires PHP 8.1 or higher. You are running PHP 7.4.33.

## Requirements

- WordPress 5.0 or higher
- Composer

## License

GPL-2.0-or-later

## Author

[Perdives](https://perdives.com)
