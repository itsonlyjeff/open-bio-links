<?php
/**
 * Privacy-friendly page views and click analytics.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Analytics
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
        add_action('template_redirect', [$this, 'maybe_handle_click'], 1);
    }

    public static function table_name(): string
    {
        global $wpdb;

        return $wpdb->prefix . 'obl_clicks';
    }

    public static function views_table_name(): string
    {
        global $wpdb;

        return $wpdb->prefix . 'obl_views';
    }

    public static function create_table(): void
    {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset = $wpdb->get_charset_collate();
        $clicks = self::table_name();
        $views = self::views_table_name();

        dbDelta("CREATE TABLE {$clicks} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            link_id varchar(64) NOT NULL,
            clicked_at datetime NOT NULL,
            referrer_host varchar(191) NOT NULL DEFAULT '',
            PRIMARY KEY  (id),
            KEY link_id (link_id),
            KEY clicked_at (clicked_at)
        ) {$charset};");

        dbDelta("CREATE TABLE {$views} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            viewed_at datetime NOT NULL,
            referrer_host varchar(191) NOT NULL DEFAULT '',
            source varchar(64) NOT NULL DEFAULT 'direct',
            PRIMARY KEY  (id),
            KEY viewed_at (viewed_at),
            KEY source (source)
        ) {$charset};");
    }

    public function maybe_handle_click(): void
    {
        $link_id = $this->requested_link_id();

        if ($link_id === '') {
            return;
        }

        $link = OBL_Links::find($link_id);
        $url = is_array($link) ? OBL_Settings::sanitize_url((string) $link['url']) : '';
        if ($link === null || !OBL_Links::is_public($link) || $url === '') {
            wp_safe_redirect(OBL_Settings::public_url(), 302);
            exit;
        }

        if ($this->should_record('click', $link['id'])) {
            $this->record($link['id']);
        }

        wp_redirect(self::destination_url($url, $link['id']), 302); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- External destinations are required.
        exit;
    }

    public function record(string $link_id): void
    {
        global $wpdb;

        $this->maybe_prune();

        $wpdb->insert(
            self::table_name(),
            [
                'link_id' => $link_id,
                'clicked_at' => current_time('mysql', true),
                'referrer_host' => $this->referrer_host(),
            ],
            ['%s', '%s', '%s']
        );
    }

    public function record_view(): void
    {
        if (!$this->should_record('view', 'page')) {
            return;
        }

        global $wpdb;

        $this->maybe_prune();

        $referrer = $this->referrer_host();
        $utm = isset($_GET['utm_source']) ? sanitize_key(wp_unslash((string) $_GET['utm_source'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        $wpdb->insert(
            self::views_table_name(),
            [
                'viewed_at' => current_time('mysql', true),
                'referrer_host' => $referrer,
                'source' => self::classify_source($referrer, $utm),
            ],
            ['%s', '%s', '%s']
        );
    }

    public static function prune(int $days = 730): void
    {
        global $wpdb;

        $since = gmdate('Y-m-d H:i:s', time() - ($days * DAY_IN_SECONDS));

        foreach ([self::table_name() => 'clicked_at', self::views_table_name() => 'viewed_at'] as $table => $column) {
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM {$table} WHERE {$column} < %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                    $since
                )
            );
        }
    }

    /**
     * @return array{total: int, by_link: array<string, int>}
     */
    public static function summary(int $days = 0): array
    {
        $report = self::report($days);

        return [
            'total' => $report['clicks'],
            'by_link' => $report['by_link'],
        ];
    }

    /**
     * @return array{views: int, clicks: int, ctr: float, by_link: array<string, int>, by_source: array<string, int>}
     */
    public static function report(int $days = 0): array
    {
        $by_link = self::count_grouped(self::table_name(), 'link_id', 'clicked_at', $days);
        $by_source = self::count_grouped(self::views_table_name(), 'source', 'viewed_at', $days);
        $clicks = array_sum($by_link);
        $views = array_sum($by_source);

        return [
            'views' => $views,
            'clicks' => $clicks,
            'ctr' => $views > 0 ? round(($clicks / $views) * 100, 1) : 0.0,
            'by_link' => $by_link,
            'by_source' => $by_source,
        ];
    }

    public static function export_csv(int $days = 0): string
    {
        global $wpdb;

        $links = [];
        foreach (OBL_Links::all() as $link) {
            $links[$link['id']] = $link['title'];
        }

        $rows = [['type', 'datetime_utc', 'link_id', 'link_title', 'source', 'referrer_host']];
        $since = $days > 0 ? gmdate('Y-m-d H:i:s', time() - ($days * DAY_IN_SECONDS)) : '';

        $view_sql = 'SELECT viewed_at, source, referrer_host FROM ' . self::views_table_name();
        $click_sql = 'SELECT clicked_at, link_id, referrer_host FROM ' . self::table_name();
        if ($since !== '') {
            $view_rows = $wpdb->get_results($wpdb->prepare($view_sql . ' WHERE viewed_at >= %s ORDER BY viewed_at ASC', $since), ARRAY_A);
            $click_rows = $wpdb->get_results($wpdb->prepare($click_sql . ' WHERE clicked_at >= %s ORDER BY clicked_at ASC', $since), ARRAY_A);
        } else {
            $view_rows = $wpdb->get_results($view_sql . ' ORDER BY viewed_at ASC', ARRAY_A);
            $click_rows = $wpdb->get_results($click_sql . ' ORDER BY clicked_at ASC', ARRAY_A);
        }

        if (is_array($view_rows)) {
            foreach ($view_rows as $row) {
                $rows[] = [
                    'view',
                    (string) ($row['viewed_at'] ?? ''),
                    '',
                    '',
                    (string) ($row['source'] ?? ''),
                    (string) ($row['referrer_host'] ?? ''),
                ];
            }
        }

        if (is_array($click_rows)) {
            foreach ($click_rows as $row) {
                $link_id = (string) ($row['link_id'] ?? '');
                $rows[] = [
                    'click',
                    (string) ($row['clicked_at'] ?? ''),
                    $link_id,
                    (string) ($links[$link_id] ?? ''),
                    '',
                    (string) ($row['referrer_host'] ?? ''),
                ];
            }
        }

        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return is_string($csv) ? $csv : '';
    }

    public static function destination_url(string $url, string $link_id): string
    {
        if (!preg_match('#^https?://#i', $url) || empty(OBL_Settings::get('append_utm', true))) {
            return $url;
        }

        $parts = wp_parse_url($url);
        $query = [];
        if (is_array($parts) && !empty($parts['query'])) {
            parse_str((string) $parts['query'], $query);
        }

        $defaults = [
            'utm_source' => sanitize_key((string) OBL_Settings::get('utm_source', 'biolinks')) ?: 'biolinks',
            'utm_medium' => 'bio',
            'utm_campaign' => sanitize_key($link_id),
        ];

        foreach ($defaults as $key => $value) {
            if (!isset($query[$key]) || $query[$key] === '') {
                $query[$key] = $value;
            }
        }

        return add_query_arg($query, $url);
    }

    public static function tracked_public_url(): string
    {
        return add_query_arg(
            [
                'utm_source' => 'qr',
                'utm_medium' => 'qr',
            ],
            OBL_Settings::public_url()
        );
    }

    public static function classify_source(string $referrer_host, string $utm_source = ''): string
    {
        $utm = sanitize_key($utm_source);
        if ($utm !== '') {
            return substr($utm, 0, 64);
        }

        $host = strtolower($referrer_host);
        if ($host === '') {
            return 'direct';
        }

        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $own = wp_parse_url(home_url('/'), PHP_URL_HOST);
        if (is_string($own) && strtolower($own) === $host) {
            return 'internal';
        }

        $map = [
            'instagram.com' => 'instagram',
            'l.instagram.com' => 'instagram',
            'tiktok.com' => 'tiktok',
            'facebook.com' => 'facebook',
            'l.facebook.com' => 'facebook',
            'lm.facebook.com' => 'facebook',
            'm.facebook.com' => 'facebook',
            'google.com' => 'google',
            'google.nl' => 'google',
            'bing.com' => 'bing',
            't.co' => 'x',
            'x.com' => 'x',
            'twitter.com' => 'x',
            'youtube.com' => 'youtube',
            'linkedin.com' => 'linkedin',
            'whatsapp.com' => 'whatsapp',
        ];

        if (isset($map[$host])) {
            return $map[$host];
        }

        foreach ($map as $domain => $source) {
            if (str_ends_with($host, '.' . $domain)) {
                return $source;
            }
        }

        return substr(sanitize_text_field($host), 0, 64);
    }

    public static function source_label(string $source): string
    {
        return match ($source) {
            'direct' => __('Direct', 'open-bio-links'),
            'internal' => __('Own website', 'open-bio-links'),
            'qr' => __('QR code', 'open-bio-links'),
            'instagram' => __('Instagram', 'open-bio-links'),
            'tiktok' => __('TikTok', 'open-bio-links'),
            'facebook' => __('Facebook', 'open-bio-links'),
            'google' => __('Google', 'open-bio-links'),
            'bing' => __('Bing', 'open-bio-links'),
            'x' => __('X', 'open-bio-links'),
            'youtube' => __('YouTube', 'open-bio-links'),
            'linkedin' => __('LinkedIn', 'open-bio-links'),
            'whatsapp' => __('WhatsApp', 'open-bio-links'),
            'biolinks' => __('Bio Links', 'open-bio-links'),
            default => $source,
        };
    }

    /**
     * @return array<string, int>
     */
    private static function count_grouped(string $table, string $column, string $date_column, int $days): array
    {
        global $wpdb;

        if ($days > 0) {
            $since = gmdate('Y-m-d H:i:s', time() - ($days * DAY_IN_SECONDS));
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT {$column} AS bucket, COUNT(*) AS total FROM {$table} WHERE {$date_column} >= %s GROUP BY {$column}", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                    $since
                ),
                ARRAY_A
            );
        } else {
            $rows = $wpdb->get_results(
                "SELECT {$column} AS bucket, COUNT(*) AS total FROM {$table} GROUP BY {$column}", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                ARRAY_A
            );
        }

        $counts = [];
        if (is_array($rows)) {
            foreach ($rows as $row) {
                $counts[(string) ($row['bucket'] ?? '')] = (int) ($row['total'] ?? 0);
            }
        }

        arsort($counts);

        return $counts;
    }

    private function requested_link_id(): string
    {
        if (!get_option('permalink_structure')) {
            return isset($_GET['obl_go']) ? sanitize_key(wp_unslash((string) $_GET['obl_go'])) : '';
        }

        global $wp;
        $request = isset($wp->request) ? trim((string) $wp->request, '/') : '';
        $pattern = '#^' . preg_quote(OBL_Settings::slug(), '#') . '/go/([^/]+)$#';
        if (preg_match($pattern, $request, $match) !== 1) {
            return '';
        }

        return sanitize_key($match[1]);
    }

    private function should_record(string $type, string $key_suffix): bool
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        if ($method === 'HEAD') {
            return false;
        }

        $agent = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if ($agent === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|curl|wget|python-requests/i', $agent) === 1) {
            return false;
        }

        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        $key = 'obl_' . $type . '_' . substr(hash_hmac('sha256', $ip . '|' . $key_suffix, wp_salt('nonce')), 0, 32);
        if (get_transient($key)) {
            return false;
        }

        set_transient($key, 1, MINUTE_IN_SECONDS);

        return true;
    }

    private function maybe_prune(): void
    {
        if (get_transient('obl_clicks_pruned')) {
            return;
        }

        self::prune();
        set_transient('obl_clicks_pruned', 1, DAY_IN_SECONDS);
    }

    private function referrer_host(): string
    {
        $referrer = isset($_SERVER['HTTP_REFERER']) ? esc_url_raw(wp_unslash((string) $_SERVER['HTTP_REFERER'])) : '';
        if ($referrer === '') {
            return '';
        }

        $host = wp_parse_url($referrer, PHP_URL_HOST);

        return is_string($host) ? sanitize_text_field($host) : '';
    }
}
