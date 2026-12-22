<?php
/**
 * Ordered organization links.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Links
{
    public const OPTION = 'obl_links';

    public static function maybe_seed(): void
    {
        if (get_option(self::OPTION) === false) {
            add_option(self::OPTION, []);
        }
    }

    /**
     * @return list<array{id: string, title: string, subtitle: string, url: string, icon: string, thumbnail_id: int, enabled: bool, featured: bool, starts_at: string, ends_at: string, order: int}>
     */
    public static function all(): array
    {
        $stored = get_option(self::OPTION, []);
        if (!is_array($stored)) {
            return [];
        }

        $links = [];
        foreach ($stored as $index => $row) {
            $link = self::normalize($row, (int) $index);
            if ($link !== null) {
                $links[] = $link;
            }
        }

        usort($links, static fn(array $a, array $b): int => $a['order'] <=> $b['order']);

        return $links;
    }

    /**
     * @return list<array{id: string, title: string, subtitle: string, url: string, icon: string, thumbnail_id: int, enabled: bool, featured: bool, starts_at: string, ends_at: string, order: int}>
     */
    public static function enabled(): array
    {
        return array_values(array_filter(
            self::all(),
            static fn(array $link): bool => self::is_public($link)
        ));
    }

    /**
     * @param array<string, mixed> $link
     */
    public static function is_public(array $link): bool
    {
        if (empty($link['enabled']) || (string) ($link['title'] ?? '') === '' || (string) ($link['url'] ?? '') === '') {
            return false;
        }

        return OBL_Settings::in_schedule((string) ($link['starts_at'] ?? ''), (string) ($link['ends_at'] ?? ''));
    }

    /**
     * @return array{id: string, title: string, subtitle: string, url: string, icon: string, thumbnail_id: int, enabled: bool, featured: bool, starts_at: string, ends_at: string, order: int}|null
     */
    public static function find(string $id): ?array
    {
        foreach (self::all() as $link) {
            if ($link['id'] === $id) {
                return $link;
            }
        }

        return null;
    }

    /**
     * @param mixed $input
     */
    public static function replace(mixed $input): void
    {
        if (!is_array($input)) {
            update_option(self::OPTION, []);
            return;
        }

        $links = [];
        $order = 0;
        $featured_taken = false;

        foreach ($input as $row) {
            $link = self::normalize($row, $order);
            if ($link === null) {
                continue;
            }

            if ($link['featured'] && $featured_taken) {
                $link['featured'] = false;
            }
            if ($link['featured']) {
                $featured_taken = true;
            }

            $link['order'] = $order;
            $links[] = $link;
            $order++;
        }

        update_option(self::OPTION, $links);
    }

    public static function click_url(array $link): string
    {
        $slug = OBL_Settings::slug();

        if (get_option('permalink_structure')) {
            return home_url('/' . $slug . '/go/' . rawurlencode($link['id']) . '/');
        }

        return home_url('/?obl_go=' . rawurlencode($link['id']));
    }

    /**
     * @param mixed $row
     * @return array{id: string, title: string, subtitle: string, url: string, icon: string, thumbnail_id: int, enabled: bool, featured: bool, starts_at: string, ends_at: string, order: int}|null
     */
    private static function normalize(mixed $row, int $fallback_order): ?array
    {
        if (!is_array($row)) {
            return null;
        }

        $title = sanitize_text_field((string) ($row['title'] ?? ''));
        $url = OBL_Settings::sanitize_url((string) ($row['url'] ?? ''));

        if ($title === '' && $url === '') {
            return null;
        }

        $id = sanitize_key((string) ($row['id'] ?? ''));
        if ($id === '') {
            $id = self::generate_id();
        }

        $icon = OBL_Icons::sanitize((string) ($row['icon'] ?? ''));
        if ($icon === '') {
            $icon = OBL_Icons::detect_from_url($url);
        }

        return [
            'id' => $id,
            'title' => $title,
            'subtitle' => sanitize_text_field((string) ($row['subtitle'] ?? '')),
            'url' => $url,
            'icon' => $icon,
            'thumbnail_id' => absint($row['thumbnail_id'] ?? 0),
            'enabled' => !empty($row['enabled']),
            'featured' => !empty($row['featured']),
            'starts_at' => OBL_Settings::sanitize_datetime((string) ($row['starts_at'] ?? '')),
            'ends_at' => OBL_Settings::sanitize_datetime((string) ($row['ends_at'] ?? '')),
            'order' => isset($row['order']) ? (int) $row['order'] : $fallback_order,
        ];
    }

    public static function thumbnail_url(array $link, string $size = 'thumbnail'): string
    {
        $thumbnail_id = absint($link['thumbnail_id'] ?? 0);
        if ($thumbnail_id <= 0) {
            return '';
        }

        $url = wp_get_attachment_image_url($thumbnail_id, $size === 'thumbnail' ? 'medium' : $size);
        if (!is_string($url) || $url === '') {
            $url = wp_get_attachment_image_url($thumbnail_id, 'full');
        }

        return is_string($url) ? $url : '';
    }

    private static function generate_id(): string
    {
        return strtolower(bin2hex(random_bytes(8)));
    }
}
