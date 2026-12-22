<?php
/**
 * WordPress admin screens.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Admin
{
    private static ?self $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function hooks(): void
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
        add_action('admin_post_obl_save_links', [$this, 'save_links']);
        add_action('admin_post_obl_save_profile', [$this, 'save_profile']);
        add_action('admin_post_obl_save_appearance', [$this, 'save_appearance']);
        add_action('admin_post_obl_save_settings', [$this, 'save_settings']);
        add_action('admin_post_obl_download_qr', [$this, 'download_qr']);
        add_action('admin_post_obl_export_stats', [$this, 'export_stats']);
        add_action('admin_notices', [$this, 'permalink_notice']);
    }

    public function register_menu(): void
    {
        add_menu_page(
            __('Bio Links', 'open-bio-links'),
            __('Bio Links', 'open-bio-links'),
            'manage_options',
            'open-bio-links',
            [$this, 'render_page'],
            'dashicons-admin-links',
            58
        );
    }

    public function enqueue(string $hook): void
    {
        if ($hook !== 'toplevel_page_open-bio-links') {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');

        OBL_Frontend::instance()->register_assets();
        wp_enqueue_style('obl-patterns');
        wp_enqueue_style('obl-admin', OBL_URL . 'admin/css/admin.css', ['obl-patterns'], OBL_VERSION);
        wp_enqueue_script('obl-admin', OBL_URL . 'admin/js/admin.js', ['jquery', 'jquery-ui-sortable'], OBL_VERSION, true);

        $icons = [];
        foreach (OBL_Icons::catalog() as $key => $icon) {
            $icons[$key] = [
                'label' => $icon['label'],
                'group' => $icon['group'],
                'svg' => $icon['svg'],
            ];
        }

        wp_localize_script('obl-admin', 'oblAdmin', [
            'chooseLogo' => __('Choose logo', 'open-bio-links'),
            'useLogo' => __('Use this logo', 'open-bio-links'),
            'copied' => __('Copied', 'open-bio-links'),
            'chooseIcon' => __('Choose icon', 'open-bio-links'),
            'chooseThumbnail' => __('Choose thumbnail', 'open-bio-links'),
            'useThumbnail' => __('Use this thumbnail', 'open-bio-links'),
            'icons' => $icons,
            'socialHosts' => OBL_Icons::social_hosts(),
        ]);

        $tab = $this->current_tab();
        if ($tab === 'appearance' || $tab === 'links') {
            OBL_Frontend::instance()->enqueue_assets();
        }
    }

    public function render_page(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'open-bio-links'));
        }

        $tab = $this->current_tab();
        $tabs = $this->tabs();
        $settings = OBL_Settings::all();
        $links = OBL_Links::all();
        $public_url = OBL_Settings::public_url();
        $updated = isset($_GET['updated']); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        include OBL_PATH . 'admin/views/page.php';
    }

    public function save_links(): void
    {
        $this->guard('obl_save_links');

        $rows = isset($_POST['obl_links']) && is_array($_POST['obl_links']) ? wp_unslash($_POST['obl_links']) : [];
        OBL_Links::replace($rows);

        $this->redirect('links');
    }

    public function save_profile(): void
    {
        $this->guard('obl_save_profile');

        OBL_Settings::update([
            'name' => isset($_POST['name']) ? wp_unslash((string) $_POST['name']) : '',
            'bio' => isset($_POST['bio']) ? wp_unslash((string) $_POST['bio']) : '',
            'logo_id' => isset($_POST['logo_id']) ? absint($_POST['logo_id']) : 0,
            'socials' => isset($_POST['socials']) && is_array($_POST['socials']) ? wp_unslash($_POST['socials']) : [],
            'banner_enabled' => !empty($_POST['banner_enabled']),
            'banner_text' => isset($_POST['banner_text']) ? wp_unslash((string) $_POST['banner_text']) : '',
            'banner_url' => isset($_POST['banner_url']) ? wp_unslash((string) $_POST['banner_url']) : '',
            'banner_starts_at' => isset($_POST['banner_starts_at']) ? wp_unslash((string) $_POST['banner_starts_at']) : '',
            'banner_ends_at' => isset($_POST['banner_ends_at']) ? wp_unslash((string) $_POST['banner_ends_at']) : '',
        ]);

        $this->redirect('profile');
    }

    public function save_appearance(): void
    {
        $this->guard('obl_save_appearance');

        OBL_Settings::update([
            'theme' => isset($_POST['theme']) ? wp_unslash((string) $_POST['theme']) : 'light',
            'accent_color' => isset($_POST['accent_color']) ? wp_unslash((string) $_POST['accent_color']) : '#1d4ed8',
            'background_color' => isset($_POST['background_color']) ? wp_unslash((string) $_POST['background_color']) : '#f4f6f8',
            'background_pattern' => isset($_POST['background_pattern']) ? wp_unslash((string) $_POST['background_pattern']) : 'none',
        ]);

        $this->redirect('appearance');
    }

    public function save_settings(): void
    {
        $this->guard('obl_save_settings');

        OBL_Settings::update([
            'slug' => isset($_POST['slug']) ? wp_unslash((string) $_POST['slug']) : 'links',
            'use_as_homepage' => !empty($_POST['use_as_homepage']),
            'append_utm' => !empty($_POST['append_utm']),
            'utm_source' => isset($_POST['utm_source']) ? wp_unslash((string) $_POST['utm_source']) : 'biolinks',
        ]);

        $this->redirect('settings');
    }

    public function download_qr(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'open-bio-links'));
        }

        check_admin_referer('obl_download_qr');

        $format = isset($_GET['format']) ? sanitize_key(wp_unslash((string) $_GET['format'])) : 'svg';
        $url = OBL_Analytics::tracked_public_url();

        if ($format === 'png') {
            nocache_headers();
            header('Content-Type: image/png');
            header('Content-Disposition: attachment; filename="open-bio-links-qr.png"');
            echo OBL_QR::png($url); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            exit;
        }

        nocache_headers();
        header('Content-Type: image/svg+xml');
        header('Content-Disposition: attachment; filename="open-bio-links-qr.svg"');
        echo OBL_QR::svg($url); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        exit;
    }

    public function export_stats(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'open-bio-links'));
        }

        check_admin_referer('obl_export_stats');

        $period = isset($_GET['period']) ? sanitize_key(wp_unslash((string) $_GET['period'])) : '30';
        $days = match ($period) {
            '7' => 7,
            'all' => 0,
            default => 30,
        };

        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="open-bio-links-stats.csv"');
        echo "\xEF\xBB\xBF";
        echo OBL_Analytics::export_csv($days); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        exit;
    }

    public function permalink_notice(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $screen = get_current_screen();
        if (!$screen || $screen->id !== 'toplevel_page_open-bio-links') {
            return;
        }

        if (get_option('permalink_structure')) {
            return;
        }

        echo '<div class="notice notice-warning"><p>';
        echo esc_html__('Pretty permalinks are disabled. Enable them under Settings → Permalinks so the bio page URL works as expected.', 'open-bio-links');
        echo '</p></div>';
    }

    /**
     * @return array<string, string>
     */
    public function tabs(): array
    {
        return [
            'links' => __('Links', 'open-bio-links'),
            'profile' => __('Profile', 'open-bio-links'),
            'appearance' => __('Appearance', 'open-bio-links'),
            'stats' => __('Statistics', 'open-bio-links'),
            'qr' => __('QR code', 'open-bio-links'),
            'settings' => __('Settings', 'open-bio-links'),
        ];
    }

    public function current_tab(): string
    {
        $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash((string) $_GET['tab'])) : 'links'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        return array_key_exists($tab, $this->tabs()) ? $tab : 'links';
    }

    private function guard(string $action): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'open-bio-links'));
        }

        check_admin_referer($action);
    }

    private function redirect(string $tab): void
    {
        wp_safe_redirect(add_query_arg([
            'page' => 'open-bio-links',
            'tab' => $tab,
            'updated' => '1',
        ], admin_url('admin.php')));
        exit;
    }
}
