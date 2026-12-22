<?php
/**
 * Organization profile and page settings.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Settings
{
    public const OPTION = 'obl_settings';

    /**
     * @return list<string>
     */
    public static function themes(): array
    {
        return ['light', 'dark', 'brand', 'minimal'];
    }

    /**
     * @return list<string>
     */
    public static function social_platforms(): array
    {
        return ['instagram', 'tiktok', 'facebook', 'website', 'email', 'youtube', 'linkedin', 'x', 'whatsapp'];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'name' => get_bloginfo('name') ?: 'Open Bio Links',
            'bio' => '',
            'logo_id' => 0,
            'socials' => [],
            'theme' => 'light',
            'accent_color' => '#1d4ed8',
            'background_color' => '#f4f6f8',
            'background_pattern' => 'none',
            'slug' => 'links',
            'use_as_homepage' => false,
            'banner_enabled' => false,
            'banner_text' => '',
            'banner_url' => '',
            'banner_starts_at' => '',
            'banner_ends_at' => '',
            'append_utm' => true,
            'utm_source' => 'biolinks',
        ];
    }

    public static function maybe_seed(): void
    {
        if (get_option(self::OPTION) === false) {
            add_option(self::OPTION, self::defaults());
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        $stored = get_option(self::OPTION, []);
        if (!is_array($stored)) {
            $stored = [];
        }

        return array_merge(self::defaults(), $stored);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();

        return $all[$key] ?? $default;
    }

    /**
     * @param array<string, mixed> $input
     */
    public static function update(array $input): void
    {
        $current = self::all();
        $next = $current;

        if (array_key_exists('name', $input)) {
            $next['name'] = sanitize_text_field((string) $input['name']);
        }

        if (array_key_exists('bio', $input)) {
            $next['bio'] = sanitize_textarea_field((string) $input['bio']);
        }

        if (array_key_exists('logo_id', $input)) {
            $next['logo_id'] = absint($input['logo_id']);
        }

        if (array_key_exists('socials', $input)) {
            $next['socials'] = self::sanitize_socials($input['socials']);
        }

        if (array_key_exists('theme', $input)) {
            $theme = sanitize_key((string) $input['theme']);
            $next['theme'] = in_array($theme, self::themes(), true) ? $theme : 'light';
        }

        if (array_key_exists('accent_color', $input)) {
            $next['accent_color'] = self::sanitize_color((string) $input['accent_color'], '#1d4ed8');
        }

        if (array_key_exists('background_color', $input)) {
            $next['background_color'] = self::sanitize_color((string) $input['background_color'], '#f4f6f8');
        }

        if (array_key_exists('background_pattern', $input)) {
            $pattern = sanitize_key((string) $input['background_pattern']);
            $next['background_pattern'] = in_array($pattern, OBL_Icons::patterns(), true) ? $pattern : 'none';
        }

        $slug_changed = false;
        if (array_key_exists('slug', $input)) {
            $slug = self::sanitize_slug((string) $input['slug']);
            $slug_changed = $slug !== (string) $current['slug'];
            $next['slug'] = $slug;
        }

        if (array_key_exists('use_as_homepage', $input)) {
            $next['use_as_homepage'] = !empty($input['use_as_homepage']);
        }

        if (array_key_exists('banner_enabled', $input)) {
            $next['banner_enabled'] = !empty($input['banner_enabled']);
        }

        if (array_key_exists('banner_text', $input)) {
            $next['banner_text'] = sanitize_text_field((string) $input['banner_text']);
        }

        if (array_key_exists('banner_url', $input)) {
            $next['banner_url'] = self::sanitize_url((string) $input['banner_url']);
        }

        if (array_key_exists('banner_starts_at', $input)) {
            $next['banner_starts_at'] = self::sanitize_datetime((string) $input['banner_starts_at']);
        }

        if (array_key_exists('banner_ends_at', $input)) {
            $next['banner_ends_at'] = self::sanitize_datetime((string) $input['banner_ends_at']);
        }

        if (array_key_exists('append_utm', $input)) {
            $next['append_utm'] = !empty($input['append_utm']);
        }

        if (array_key_exists('utm_source', $input)) {
            $source = sanitize_key((string) $input['utm_source']);
            $next['utm_source'] = $source !== '' ? $source : 'biolinks';
        }

        update_option(self::OPTION, $next);

        if ($slug_changed) {
            OBL_Frontend::register_rewrites();
            flush_rewrite_rules();
        }
    }

    public static function slug(): string
    {
        return self::sanitize_slug((string) self::get('slug', 'links'));
    }

    public static function public_url(): string
    {
        if (!empty(self::get('use_as_homepage'))) {
            return home_url('/');
        }

        return home_url('/' . self::slug() . '/');
    }

    public static function logo_url(string $size = 'medium'): string
    {
        $logo_id = absint(self::get('logo_id', 0));
        if ($logo_id <= 0) {
            return '';
        }

        $url = wp_get_attachment_image_url($logo_id, $size);

        return is_string($url) ? $url : '';
    }

    /**
     * @return list<array{platform: string, url: string}>
     */
    public static function socials(): array
    {
        $socials = self::get('socials', []);

        return is_array($socials) ? self::sanitize_socials($socials) : [];
    }

    public static function pattern(): string
    {
        $pattern = sanitize_key((string) self::get('background_pattern', 'none'));

        return in_array($pattern, OBL_Icons::patterns(), true) ? $pattern : 'none';
    }

    public static function pattern_class(): string
    {
        $pattern = self::pattern();

        return $pattern === 'none' ? '' : 'obl-pattern-' . $pattern;
    }

    public static function sanitize_slug(string $slug): string
    {
        $slug = sanitize_title($slug);
        $reserved = ['wp-admin', 'wp-content', 'wp-includes', 'wp-json', 'feed', 'embed', 'admin', 'login'];

        if ($slug === '' || in_array($slug, $reserved, true)) {
            return 'links';
        }

        return $slug;
    }

    public static function sanitize_datetime(string $value): string
    {
        $value = trim(str_replace('T', ' ', $value));
        if ($value === '') {
            return '';
        }

        $formats = ['Y-m-d H:i:s', 'Y-m-d H:i'];
        foreach ($formats as $format) {
            $parsed = DateTimeImmutable::createFromFormat($format, $value);
            if ($parsed instanceof DateTimeImmutable) {
                return $parsed->format('Y-m-d H:i:s');
            }
        }

        return '';
    }

    public static function in_schedule(string $starts_at, string $ends_at): bool
    {
        $now = current_time('mysql');
        if ($starts_at !== '' && $starts_at > $now) {
            return false;
        }
        if ($ends_at !== '' && $ends_at < $now) {
            return false;
        }

        return true;
    }

    /**
     * @return array{text: string, url: string}|null
     */
    public static function active_banner(): ?array
    {
        if (empty(self::get('banner_enabled'))) {
            return null;
        }

        $text = trim((string) self::get('banner_text', ''));
        if ($text === '' || !self::in_schedule((string) self::get('banner_starts_at', ''), (string) self::get('banner_ends_at', ''))) {
            return null;
        }

        return [
            'text' => $text,
            'url' => self::sanitize_url((string) self::get('banner_url', '')),
        ];
    }

    public static function datetime_local_value(string $value): string
    {
        if ($value === '') {
            return '';
        }

        return str_replace(' ', 'T', substr($value, 0, 16));
    }

    public static function sanitize_url(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        if (str_starts_with(strtolower($url), 'mailto:')) {
            $email = sanitize_email(substr($url, 7));
            return $email !== '' ? 'mailto:' . $email : '';
        }

        if (str_starts_with(strtolower($url), 'tel:')) {
            $tel = preg_replace('/[^0-9+().\-\s]/', '', substr($url, 4)) ?? '';
            $tel = trim($tel);
            return $tel !== '' ? 'tel:' . $tel : '';
        }

        if (preg_match('#^([a-z][a-z0-9+.-]*):#i', $url, $match) === 1) {
            $scheme = strtolower($match[1]);
            if (!in_array($scheme, ['http', 'https'], true)) {
                return '';
            }
        } else {
            $url = 'https://' . ltrim($url, '/');
        }

        $sanitized = esc_url_raw($url, ['http', 'https']);
        if (!is_string($sanitized) || $sanitized === '' || !self::is_allowed_http_url($sanitized)) {
            return '';
        }

        return $sanitized;
    }

    public static function is_allowed_http_url(string $url): bool
    {
        $parts = wp_parse_url($url);
        if (!is_array($parts)) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if ($host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
            return true;
        }

        if (!str_contains($host, '.')) {
            return false;
        }

        return (bool) filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME);
    }

    private static function sanitize_color(string $color, string $fallback): string
    {
        $sanitized = sanitize_hex_color($color);

        return is_string($sanitized) && $sanitized !== '' ? $sanitized : $fallback;
    }

    /**
     * @param mixed $socials
     * @return list<array{platform: string, url: string}>
     */
    private static function sanitize_socials(mixed $socials): array
    {
        if (!is_array($socials)) {
            return [];
        }

        $clean = [];
        $allowed = self::social_platforms();

        foreach ($socials as $row) {
            if (!is_array($row)) {
                continue;
            }

            $platform = sanitize_key((string) ($row['platform'] ?? ''));
            $url = self::sanitize_url((string) ($row['url'] ?? ''));

            if ($platform === 'email' && $url !== '' && !str_starts_with($url, 'mailto:')) {
                $email = sanitize_email(preg_replace('#^https?://#i', '', $url) ?? '');
                $url = $email !== '' ? 'mailto:' . $email : '';
            }

            if (!in_array($platform, $allowed, true) || $url === '') {
                continue;
            }

            $clean[] = [
                'platform' => $platform,
                'url' => $url,
            ];
        }

        return $clean;
    }
}
