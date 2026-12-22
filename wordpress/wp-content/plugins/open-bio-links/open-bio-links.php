<?php
/**
 * Plugin Name: Open Bio Links
 * Description: A free and open-source link page for organizations.
 * Version: 0.1.11
 * Requires at least: 6.5
 * Requires PHP: 8.2
 * Author: AltData
 * Plugin URI: https://github.com/itsonlyjeff/open-bio-links
 * License: GPL-2.0-or-later
 * Text Domain: open-bio-links
 * Domain Path: /languages
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('OBL_VERSION', '0.1.11');
define('OBL_FILE', __FILE__);
define('OBL_PATH', plugin_dir_path(__FILE__));
define('OBL_URL', plugin_dir_url(__FILE__));

require_once OBL_PATH . 'includes/class-plugin.php';

register_activation_hook(__FILE__, ['OBL_Plugin', 'activate']);
register_deactivation_hook(__FILE__, ['OBL_Plugin', 'deactivate']);

OBL_Plugin::instance()->boot();
