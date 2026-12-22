<?php
/**
 * Public bio page, shortcode, and template rendering.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Frontend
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
        add_filter('query_vars', [$this, 'query_vars']);
        add_action('template_redirect', [$this, 'maybe_render_page'], 5);
        add_shortcode('open_bio_links', [$this, 'render_shortcode']);
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
    }

    /**
     * @param list<string> $vars
     * @return list<string>
     */
    public function query_vars(array $vars): array
    {
        $vars[] = 'obl_page';
        $vars[] = 'obl_go';

        return $vars;
    }

    public static function register_rewrites(): void
    {
        $slug = OBL_Settings::slug();

        add_rewrite_rule('^' . preg_quote($slug, '/') . '/?$', 'index.php?obl_page=1', 'top');
        add_rewrite_rule('^' . preg_quote($slug, '/') . '/go/([^/]+)/?$', 'index.php?obl_go=$matches[1]', 'top');
        add_rewrite_tag('%obl_page%', '1');
        add_rewrite_tag('%obl_go%', '([^&]+)');
    }

    public function register_assets(): void
    {
        wp_register_style('obl-fonts', OBL_URL . 'public/css/fonts.css', [], OBL_VERSION);
        wp_register_style('obl-frontend', OBL_URL . 'public/css/frontend.css', ['obl-fonts'], OBL_VERSION);
        wp_register_style('obl-patterns', OBL_URL . 'public/css/patterns.css', ['obl-frontend'], OBL_VERSION);

        foreach (OBL_Settings::themes() as $theme) {
            wp_register_style(
                'obl-theme-' . $theme,
                OBL_URL . 'public/css/themes/' . $theme . '.css',
                ['obl-frontend'],
                OBL_VERSION
            );
        }
    }

    public function enqueue_assets(): void
    {
        $this->register_assets();

        $theme = (string) OBL_Settings::get('theme', 'light');
        if (!in_array($theme, OBL_Settings::themes(), true)) {
            $theme = 'light';
        }

        wp_enqueue_style('obl-fonts');
        wp_enqueue_style('obl-frontend');
        wp_enqueue_style('obl-theme-' . $theme);
        wp_enqueue_style('obl-patterns');
    }

    public function is_public_page_request(): bool
    {
        if (!get_option('permalink_structure')) {
            return isset($_GET['obl_page']); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        }

        global $wp;
        $request = isset($wp->request) ? trim((string) $wp->request, '/') : '';

        return $request === OBL_Settings::slug();
    }

    public function maybe_render_page(): void
    {
        if (is_admin()) {
            return;
        }

        $is_page = $this->is_public_page_request();
        $is_home = !empty(OBL_Settings::get('use_as_homepage')) && is_front_page() && !is_paged();

        if (!$is_page && !$is_home) {
            return;
        }

        add_filter('show_admin_bar', '__return_false');
        add_action('wp_enqueue_scripts', [$this, 'isolate_assets'], 100);
        remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
        remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
        remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
        remove_action('wp_head', 'wp_print_font_faces', 50);
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');

        $this->render_document();
        exit;
    }

    public function isolate_assets(): void
    {
        global $wp_styles, $wp_scripts;

        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');

        if ($wp_styles instanceof WP_Styles) {
            foreach ($wp_styles->queue as $handle) {
                if (!str_starts_with((string) $handle, 'obl-')) {
                    wp_dequeue_style($handle);
                }
            }
        }

        if ($wp_scripts instanceof WP_Scripts) {
            foreach ($wp_scripts->queue as $handle) {
                wp_dequeue_script($handle);
            }
        }
    }

    public function render_shortcode(): string
    {
        $this->enqueue_assets();

        return $this->card_html(false);
    }

    public function render_document(): void
    {
        $this->enqueue_assets();

        $settings = OBL_Settings::all();
        $theme = (string) $settings['theme'];

        status_header(200);
        nocache_headers();

        OBL_Analytics::instance()->record_view();

        include OBL_PATH . 'public/templates/page.php';
    }

    public function card_html(bool $standalone = true): string
    {
        $settings = OBL_Settings::all();
        $links = OBL_Links::enabled();
        $socials = OBL_Settings::socials();
        $logo_url = OBL_Settings::logo_url('medium');
        $theme = (string) $settings['theme'];
        $banner = OBL_Settings::active_banner();

        ob_start();
        include OBL_PATH . 'public/templates/card.php';

        return (string) ob_get_clean();
    }

    public static function inline_style_vars(): string
    {
        $accent = (string) OBL_Settings::get('accent_color', '#1d4ed8');
        $background = (string) OBL_Settings::get('background_color', '#f4f6f8');
        $theme = (string) OBL_Settings::get('theme', 'light');
        $fg = self::contrast_color($background, $theme);
        $muted = $fg === '#ffffff' ? 'rgba(255,255,255,0.92)' : 'rgba(17,24,39,0.72)';

        return sprintf(
            '--obl-accent:%1$s;--obl-bg:%2$s;--obl-fg:%3$s;--obl-muted:%4$s;',
            esc_attr($accent),
            esc_attr($background),
            esc_attr($fg),
            esc_attr($muted)
        );
    }

    public static function contrast_color(string $background, string $theme = 'light'): string
    {
        if ($theme === 'dark') {
            return '#ffffff';
        }

        $hex = ltrim($background, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            return '#111827';
        }

        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;
        $luminance = (0.2126 * self::linearize($r)) + (0.7152 * self::linearize($g)) + (0.0722 * self::linearize($b));

        return $luminance < 0.55 ? '#ffffff' : '#111827';
    }

    private static function linearize(float $channel): float
    {
        return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
    }

    /**
     * @return array{title: string, description: string, url: string, image: string, color: string}
     */
    public static function share_meta(): array
    {
        $name = trim((string) OBL_Settings::get('name', ''));
        $bio = trim((string) OBL_Settings::get('bio', ''));
        $title = $name !== '' ? $name : (string) get_bloginfo('name');
        $description = $bio !== '' ? $bio : $title;
        $description = wp_strip_all_tags($description);
        if (function_exists('mb_substr')) {
            $description = mb_substr($description, 0, 200);
        } else {
            $description = substr($description, 0, 200);
        }

        $image = OBL_Settings::logo_url('large');
        if ($image === '') {
            $image = OBL_Settings::logo_url('full');
        }
        if ($image === '') {
            $site_icon = get_site_icon_url(512);
            $image = is_string($site_icon) ? $site_icon : '';
        }

        return [
            'title' => $title,
            'description' => $description,
            'url' => OBL_Settings::public_url(),
            'image' => $image,
            'color' => (string) OBL_Settings::get('background_color', '#f4f6f8'),
        ];
    }

    public static function social_label(string $platform): string
    {
        return match ($platform) {
            'website' => __('Website', 'open-bio-links'),
            'email' => __('Email', 'open-bio-links'),
            'instagram' => __('Instagram', 'open-bio-links'),
            'facebook' => __('Facebook', 'open-bio-links'),
            'linkedin' => __('LinkedIn', 'open-bio-links'),
            'youtube' => __('YouTube', 'open-bio-links'),
            'x' => __('X', 'open-bio-links'),
            'tiktok' => __('TikTok', 'open-bio-links'),
            'whatsapp' => __('WhatsApp', 'open-bio-links'),
            default => ucfirst($platform),
        };
    }

    public static function social_icon(string $platform): string
    {
        $svg = OBL_Icons::svg($platform);

        return $svg !== '' ? $svg : OBL_Icons::svg('website');
    }
}
