# PHP Support Notices for WordPress

A reusable Composer package that dynamically reads PHP version requirements from your `composer.json` and displays WordPress admin notices when the PHP version is unsupported.

## Features

✅ **Dynamic**: Automatically reads PHP requirements from `composer.json`
✅ **Single Source of Truth**: Define PHP version requirement once in `composer.json`
✅ **WordPress Native**: Uses WordPress admin notices
✅ **Flexible**: Customizable notice types and messages
✅ **Simple**: One-line integration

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
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check PHP version BEFORE loading autoloader
// This prevents fatal errors from dependencies that require newer PHP
require_once __DIR__ . '/vendor/perdives/php-support-notices-for-wordpress/standalone-checker.php';

if ( ! perdives_check_php_version( 'My Plugin', __DIR__ . '/composer.json' ) ) {
    // PHP version not supported - notice shown, stop loading
    return;
}

// PHP version is supported - safe to load autoloader and dependencies
require_once __DIR__ . '/vendor/autoload.php';

// Initialize your plugin
add_action( 'plugins_loaded', 'my_plugin_init' );
```

### How It Works

1. Reads `composer.json` from your plugin
2. Parses the `require.php` constraint
3. Compares with current PHP version
4. Shows admin notice if unsupported
5. Prevents plugin initialization

### Supported composer.json Formats

The checker understands these constraint formats:

```json
{
  "require": {
    "php": ">=8.1"      // ✅ Greater than or equal
  }
}
```

```json
{
  "require": {
    "php": "^8.1"       // ✅ Caret (8.1.0 to <9.0.0)
  }
}
```

```json
{
  "require": {
    "php": "~8.1.0"     // ✅ Tilde (8.1.0 to <8.2.0)
  }
}
```

```json
{
  "require": {
    "php": "8.1.*"      // ✅ Wildcard
  }
}
```

### Customizing the Notice

#### Change Notice Type

```php
$php_checker->hook_admin_notice([
    'type' => 'warning'  // Options: 'error', 'warning', 'info'
]);
```

#### Make Notice Dismissible

```php
$php_checker->hook_admin_notice([
    'dismissible' => true
]);
```

#### Custom Message

```php
$php_checker->hook_admin_notice([
    'message' => sprintf(
        'Please upgrade PHP to %s to use our awesome features!',
        $php_checker->get_required_version()
    )
]);
```

#### All Options

```php
$php_checker->hook_admin_notice([
    'type'        => 'error',
    'dismissible' => false,
    'message'     => 'Custom message here'
]);
```

### Manual Notice Display

If you need more control:

```php
if ( ! $php_checker->is_version_supported() ) {
    add_action( 'admin_notices', function() use ( $php_checker ) {
        $php_checker->display_admin_notice([
            'type' => 'warning'
        ]);
    });
}
```

### Conditional Loading

```php
// Only load plugin features if PHP version is supported
if ( $php_checker->should_load_plugin() ) {
    // Initialize main plugin
    add_action( 'plugins_loaded', 'my_plugin_init' );
} else {
    // Show admin notice (automatically hooked)
    $php_checker->hook_admin_notice();
}
```

### Getting Version Information

```php
// Get required version from composer.json
$required = perdives_get_required_php_version( __DIR__ . '/composer.json' ); // e.g., "8.1"

// Current PHP version
$current = PHP_VERSION; // e.g., "7.4.33"

// Check if supported
$supported = version_compare( PHP_VERSION, $required, '>=' ); // true or false
```

## Example: Complete Plugin Integration

```php
<?php
/**
 * Plugin Name: Hetzner Offload
 * Description: Media offload to Hetzner
 * Version: 1.0.0
 * Requires PHP: 8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load Composer autoloader
if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    add_action( 'admin_notices', function() {
        echo '<div class="notice notice-error"><p>';
        echo '<strong>Hetzner Offload:</strong> Please run <code>composer install</code>.';
        echo '</p></div>';
    });
    return;
}

require_once __DIR__ . '/vendor/autoload.php';

// Check PHP version
$php_checker = new \Perdives\PhpSupportNotices\PhpVersionChecker(
    'Hetzner Offload',
    __DIR__ . '/composer.json'
);

// Show notice and prevent loading if unsupported
if ( ! $php_checker->should_load_plugin() ) {
    $php_checker->hook_admin_notice([
        'type' => 'error',
        'dismissible' => false
    ]);
    return;
}

// PHP version is supported - initialize plugin
add_action( 'plugins_loaded', function() {
    \HetznerOffload\Plugin::get_instance();
});
```

## Admin Notice Examples

### Default Error Notice

![Default Notice](docs/notice-error.png)

Shows:
> **Hetzner Offload** requires PHP 8.1 or higher. You are running PHP 7.4.33. Please upgrade your PHP version to use this plugin.

### Warning Notice (Dismissible)

```php
$php_checker->hook_admin_notice([
    'type' => 'warning',
    'dismissible' => true,
    'message' => 'Your PHP version is outdated. Some features may not work correctly.'
]);
```

### Info Notice

```php
$php_checker->hook_admin_notice([
    'type' => 'info',
    'message' => 'For best performance, upgrade to PHP 8.2 or higher.'
]);
```

## Benefits

### Before (Manual Version Checking)

```php
// Hard-coded version check
if ( version_compare( PHP_VERSION, '8.1.0', '<' ) ) {
    add_action( 'admin_notices', function() {
        echo '<div class="notice notice-error"><p>';
        echo 'Plugin requires PHP 8.1 or higher. You are running ' . PHP_VERSION;
        echo '</p></div>';
    });
    return;
}
```

**Problems:**
- ❌ Hard-coded version number
- ❌ Must update in two places (composer.json + code)
- ❌ Easy to forget updating
- ❌ Not DRY

### After (This Package)

```php
require_once __DIR__ . '/vendor/perdives/php-support-notices-for-wordpress/standalone-checker.php';

if ( ! perdives_check_php_version( 'My Plugin', __DIR__ . '/composer.json' ) ) {
    return;
}
```

**Benefits:**
- ✅ Version defined once in `composer.json`
- ✅ Automatically stays in sync
- ✅ Reusable across all plugins
- ✅ Clean and DRY
- ✅ Prevents fatal errors from dependencies

## Requirements

- PHP 7.4 or higher (the package itself supports older PHP for compatibility)
- WordPress 5.0 or higher
- Composer

## License

GPL-2.0-or-later

## Author

[Perdives](https://perdives.com)

## Contributing

Contributions welcome! Please open an issue or PR on GitHub.
