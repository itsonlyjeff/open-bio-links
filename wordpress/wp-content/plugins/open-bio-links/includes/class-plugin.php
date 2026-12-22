<?php
/**
 * Plugin bootstrap.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Plugin
{
    private static ?self $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function boot(): void
    {
        $this->includes();

        add_action('plugins_loaded', [$this, 'load_textdomain']);
        add_action('plugins_loaded', [$this, 'maybe_upgrade']);
        add_action('plugins_loaded', [OBL_Updates::class, 'boot']);
        add_action('init', [$this, 'register_rewrites']);
        add_action('init', [OBL_Block::class, 'register']);

        OBL_Frontend::instance()->hooks();
        OBL_Analytics::instance()->hooks();

        if (is_admin()) {
            OBL_Admin::instance()->hooks();
        }
    }

    public static function activate(): void
    {
        require_once OBL_PATH . 'includes/class-settings.php';
        require_once OBL_PATH . 'includes/class-icons.php';
        require_once OBL_PATH . 'includes/class-links.php';
        require_once OBL_PATH . 'includes/class-analytics.php';
        require_once OBL_PATH . 'includes/class-frontend.php';

        OBL_Settings::maybe_seed();
        OBL_Links::maybe_seed();
        OBL_Analytics::create_table();

        OBL_Frontend::register_rewrites();
        flush_rewrite_rules();

        update_option('obl_version', OBL_VERSION);
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }

    public function load_textdomain(): void
    {
        load_plugin_textdomain('open-bio-links', false, dirname(plugin_basename(OBL_FILE)) . '/languages');
    }

    public function maybe_upgrade(): void
    {
        if (get_option('obl_version') === OBL_VERSION && get_option(OBL_Settings::OPTION) !== false) {
            return;
        }

        OBL_Settings::maybe_seed();
        OBL_Links::maybe_seed();
        OBL_Analytics::create_table();
        OBL_Analytics::prune();
        update_option('obl_version', OBL_VERSION);
    }

    public function register_rewrites(): void
    {
        OBL_Frontend::register_rewrites();
    }

    private function includes(): void
    {
        require_once OBL_PATH . 'includes/class-settings.php';
        require_once OBL_PATH . 'includes/class-icons.php';
        require_once OBL_PATH . 'includes/class-links.php';
        require_once OBL_PATH . 'includes/class-analytics.php';
        require_once OBL_PATH . 'includes/class-qr.php';
        require_once OBL_PATH . 'includes/class-frontend.php';
        require_once OBL_PATH . 'includes/class-block.php';
        require_once OBL_PATH . 'includes/class-admin.php';
        require_once OBL_PATH . 'includes/class-updates.php';
    }
}
