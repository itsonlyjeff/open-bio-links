<?php
/**
 * Icon catalog, rendering, and social URL detection.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Icons
{
    /**
     * @return list<string>
     */
    public static function patterns(): array
    {
        return ['none', 'dots', 'grid', 'diagonal', 'waves', 'plus', 'morph'];
    }

    /**
     * @return array<string, array{label: string, group: string, svg: string}>
     */
    public static function catalog(): array
    {
        return [
            'instagram' => ['label' => __('Instagram', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Zm10 2H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2Zm-5 3.2A3.8 3.8 0 1 1 8.2 12 3.8 3.8 0 0 1 12 8.2Zm0 2A1.8 1.8 0 1 0 13.8 12 1.8 1.8 0 0 0 12 10.2ZM17.2 6.6a1 1 0 1 1-1 1 1 1 0 0 1 1-1Z')],
            'facebook' => ['label' => __('Facebook', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M22 12.07C22 6.48 17.52 2 11.93 2S1.86 6.48 1.86 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.4V9.84c0-2.37 1.4-3.68 3.55-3.68 1.03 0 2.11.18 2.11.18v2.32h-1.19c-1.17 0-1.54.73-1.54 1.48v1.78h2.62l-.42 2.9h-2.2V22c4.78-.75 8.44-4.91 8.44-9.93')],
            'linkedin' => ['label' => __('LinkedIn', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M6.5 9H4v11h2.5V9ZM5.2 4A1.6 1.6 0 1 0 5.2 7.2 1.6 1.6 0 0 0 5.2 4ZM20 20h-2.5v-5.6c0-1.8-.7-2.4-1.8-2.4s-1.9.8-1.9 2.5V20H11.3V9H14v1.5A3.3 3.3 0 0 1 17 8.8c2.2 0 3 1.4 3 4.2V20Z')],
            'youtube' => ['label' => __('YouTube', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M23 12.2s0-3.2-.4-4.6a2.9 2.9 0 0 0-2-2C18.4 5 12 5 12 5s-6.4 0-8.6.6a2.9 2.9 0 0 0-2 2C1 9 1 12.2 1 12.2s0 3.2.4 4.6a2.9 2.9 0 0 0 2 2C5.6 19.4 12 19.4 12 19.4s6.4 0 8.6-.6a2.9 2.9 0 0 0 2-2c.4-1.4.4-4.6.4-4.6ZM9.8 15.5v-6.6l6.2 3.3-6.2 3.3Z')],
            'x' => ['label' => __('X', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M14.7 10.4 22 2h-2.2l-6.3 7.2L8.3 2H2l7.7 11.1L2 22h2.2l6.9-7.8L15.7 22H22l-7.3-11.6Zm-2.4 2.8-.8-1.1L5 3.5h2.6l5.1 7.2.8 1.1 6.7 9.5h-2.6l-5.3-7.9Z')],
            'tiktok' => ['label' => __('TikTok', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.69a8.18 8.18 0 0 0 4.76 1.52V6.79a4.85 4.85 0 0 1-1-.1')],
            'whatsapp' => ['label' => __('WhatsApp', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M12 2a10 10 0 0 0-8.7 14.9L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 20Zm4.4-5.9c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.8 1-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.2 0-.4.1-.5l.4-.4.1-.3a.5.5 0 0 0 0-.4c0-.1-.5-1.3-.7-1.7s-.4-.4-.5-.4h-.5a1 1 0 0 0-.7.3 2.9 2.9 0 0 0-.9 2.2 5 5 0 0 0 1.1 2.7 11.5 11.5 0 0 0 4.4 3.9 5 5 0 0 0 2.3.7 2.2 2.2 0 0 0 1.5-.7 1.8 1.8 0 0 0 .4-1.3c0-.1-.2-.2-.4-.3Z')],
            'github' => ['label' => __('GitHub', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.8c-2.8.6-3.4-1.2-3.4-1.2-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.7.4-1.1.6-1.4-2.2-.2-4.6-1.1-4.6-5a3.9 3.9 0 0 1 1-2.7 3.6 3.6 0 0 1 .1-2.7s.8-.3 2.8 1a9.6 9.6 0 0 1 5 0c2-1.3 2.8-1 2.8-1a3.6 3.6 0 0 1 .1 2.7 3.9 3.9 0 0 1 1 2.7c0 3.9-2.3 4.8-4.6 5 .4.3.7 1 .7 2v3c0 .3.2.6.7.5A10 10 0 0 0 12 2Z')],
            'spotify' => ['label' => __('Spotify', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm4.6 14.4a.7.7 0 0 1-1 .2 8.4 8.4 0 0 0-8.3-.6.7.7 0 1 1-.6-1.3 9.8 9.8 0 0 1 9.7.7.7.7 0 0 1 .2 1Zm1.3-2.8a.9.9 0 0 1-1.2.3 10.4 10.4 0 0 0-10.2-.7.9.9 0 1 1-.8-1.6 12.2 12.2 0 0 1 12 .8.9.9 0 0 1 .2 1.2Zm.1-2.9a1 1 0 0 1-1.4.3 12.6 12.6 0 0 0-12.3-.8 1 1 0 1 1-.9-1.8 14.6 14.6 0 0 1 14.3 1 1 1 0 0 1 .3 1.3Z')],
            'pinterest' => ['label' => __('Pinterest', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2 0-2.9l1.3-5.4s-.3-.7-.3-1.6c0-1.5.9-2.6 2-2.6.9 0 1.4.7 1.4 1.5 0 .9-.6 2.3-.9 3.5-.3 1.1.5 1.9 1.6 1.9 1.9 0 3.2-2.4 3.2-5.3 0-2.2-1.5-3.8-4.2-3.8a4.8 4.8 0 0 0-5 4.8c0 .9.3 1.5.7 2 .1.1.1.2.1.4l-.3 1c0 .3-.2.4-.5.2-1.4-.6-2-2.1-2-3.8 0-2.8 2.4-6.2 7.1-6.2 3.8 0 6.3 2.7 6.3 5.7 0 3.9-2.2 6.8-5.4 6.8-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.8 1.9-1.3 2.6A10 10 0 1 0 12 2Z')],
            'telegram' => ['label' => __('Telegram', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M21.5 4.5 2.8 11.6c-1.3.5-1.3 1.2-.2 1.5l4.8 1.5 1.8 5.6c.2.7.1.9.8.9.5 0 .7-.2 1-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.3-.5-1.9-1.4-1.5ZM8.7 14.3l9.6-6.1c.5-.3.9-.1.6.2l-8.2 7.4-.3 3.4-1.7-5Z')],
            'threads' => ['label' => __('Threads', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M16.7 11.2c-.1-2.3-1.4-3.7-3.6-3.8h-.2c-1.3 0-2.4.5-3.1 1.5l1.3.9c.4-.6 1.1-.9 1.8-.9h.1c1.3.1 2 .8 2.1 2.1-.6-.2-1.3-.3-2-.3-2.3 0-3.8 1.2-3.8 3.1 0 1.8 1.5 3 3.6 3 1.6 0 2.8-.7 3.4-2 .4.6.6 1.4.6 2.3 0 2.3-1.6 3.7-4.1 3.7-2.8 0-4.6-2-4.6-5.1 0-3.2 1.8-5.2 4.6-5.2.9 0 1.7.2 2.4.6l.8-1.4A6.4 6.4 0 0 0 12.8 6C8.9 6 6.4 8.8 6.4 12.8c0 4 2.5 6.8 6.4 6.8 3.5 0 5.8-2.2 5.8-5.5 0-1.4-.4-2.6-1.1-3.5.1-.4.2-.9.2-1.4Zm-3.8 3.7c-1.1 0-1.8-.5-1.8-1.3 0-.9.8-1.4 2.1-1.4.6 0 1.2.1 1.7.3-.2 1.5-1 2.4-2 2.4Z')],
            'website' => ['label' => __('Website', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm7.9 9h-3.2a15.4 15.4 0 0 0-1.3-5.1A8 8 0 0 1 19.9 11ZM12 4c.9 1.3 1.7 3.5 2 7H10c.3-3.5 1.1-5.7 2-7ZM4.1 13h3.2c.2 1.9.7 3.6 1.3 5.1A8 8 0 0 1 4.1 13Zm3.2-2H4.1a8 8 0 0 1 4.5-5.1A15.4 15.4 0 0 0 7.3 11ZM12 20c-.9-1.3-1.7-3.5-2-7h4c-.3 3.5-1.1 5.7-2 7Zm2.7-1.9c.6-1.5 1.1-3.2 1.3-5.1h3.2a8 8 0 0 1-4.5 5.1Z')],
            'email' => ['label' => __('Email', 'open-bio-links'), 'group' => 'social', 'svg' => self::svg_path('M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5L4 8V6l8 5 8-5v2Z')],
            'link' => ['label' => __('Link', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M10.6 13.4a1 1 0 0 1 0-1.4l3-3a3 3 0 0 1 4.2 4.2l-1.5 1.5a1 1 0 1 1-1.4-1.4l1.5-1.5a1 1 0 0 0-1.4-1.4l-3 3a1 1 0 0 1-1.4 0Zm2.8-2.8a1 1 0 0 1 0 1.4l-3 3a3 3 0 1 1-4.2-4.2l1.5-1.5a1 1 0 0 1 1.4 1.4L7.6 12a1 1 0 1 0 1.4 1.4l3-3a1 1 0 0 1 1.4 0Z')],
            'heart' => ['label' => __('Heart', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M12 21s-7.2-4.4-9.3-8.2C.8 9.6 2.4 6 6 6c2 0 3.2 1.1 4 2.1C10.8 7.1 12 6 14 6c3.6 0 5.2 3.6 3.3 6.8C19.2 16.6 12 21 12 21Z')],
            'star' => ['label' => __('Star', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('m12 3 2.6 5.7 6.2.7-4.6 4.2 1.3 6.1L12 16.8 6.5 19.7l1.3-6.1L3.2 9.4l6.2-.7L12 3Z')],
            'calendar' => ['label' => __('Calendar', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M7 3h2v2h6V3h2v2h3v16H4V5h3V3Zm12 8H5v8h14v-8ZM5 9h14V7H5v2Z')],
            'phone' => ['label' => __('Phone', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M7 3h3l1.5 4-2 1.2a12 12 0 0 0 5.3 5.3L16 12l4 1.5V17a2 2 0 0 1-2 2A15 15 0 0 1 5 6a2 2 0 0 1 2-3Z')],
            'map' => ['label' => __('Location', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M12 2a7 7 0 0 1 7 7c0 5.2-7 13-7 13S5 14.2 5 9a7 7 0 0 1 7-7Zm0 9.5A2.5 2.5 0 1 0 12 6a2.5 2.5 0 0 0 0 5.5Z')],
            'shop' => ['label' => __('Shop', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M4 7h16l-1.2 12.1A2 2 0 0 1 16.8 21H7.2a2 2 0 0 1-2-1.9L4 7Zm4-3h8l1 3H7l1-3Z')],
            'download' => ['label' => __('Download', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M11 3h2v10.2l3.1-3.1 1.4 1.4L12 17l-5.5-5.5 1.4-1.4L11 13.2V3ZM5 19h14v2H5v-2Z')],
            'document' => ['label' => __('Document', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M7 3h7l5 5v13H7V3Zm7 1.5V9h4.5L14 4.5ZM9 12h6v2H9v-2Zm0 4h6v2H9v-2Z')],
            'users' => ['label' => __('People', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M9 11a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm7.5-.5a2.8 2.8 0 1 1 0-5.5 2.8 2.8 0 0 1 0 5.5ZM3 19.2C3.4 16.2 5.8 14 9 14s5.6 2.2 6 5.2V20H3v-.8Zm12.2.8v-.6c.2-1.5.9-2.8 2-3.7 1.8.4 3.2 1.8 3.6 3.7V20h-5.6Z')],
            'camera' => ['label' => __('Camera', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M9 5h6l1.2 2H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2.8L9 5Zm3 12.5A4.5 4.5 0 1 0 12 8a4.5 4.5 0 0 0 0 9.5Zm0-2A2.5 2.5 0 1 1 12 10a2.5 2.5 0 0 1 0 5.5Z')],
            'music' => ['label' => __('Music', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M9 18.5A2.5 2.5 0 1 1 6.5 16H9V5l10-2v11.5A2.5 2.5 0 1 1 16.5 12H19V6.2L9 8.1v10.4Z')],
            'play' => ['label' => __('Play', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M8 5.5v13l11-6.5L8 5.5Z')],
            'gift' => ['label' => __('Gift', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M20 8h-2.2A3 3 0 0 0 12 5.2 3 3 0 0 0 6.2 8H4v4h16V8ZM9 6.5A1.5 1.5 0 1 1 9 9.5 1.5 1.5 0 0 1 9 6.5Zm6 0A1.5 1.5 0 1 1 15 9.5 1.5 1.5 0 0 1 15 6.5ZM4 13h7v8H6a2 2 0 0 1-2-2v-6Zm9 0h7v6a2 2 0 0 1-2 2h-5v-8Z')],
            'home' => ['label' => __('Home', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M12 3 3 11h2v9h6v-6h2v6h6v-9h2L12 3Z')],
            'info' => ['label' => __('Info', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-6h2v6Zm0-8h-2V7h2v2Z')],
            'chat' => ['label' => __('Chat', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M4 4h16v11H8l-4 4V4Zm3 4v2h10V8H7Zm0 4v2h7v-2H7Z')],
            'ticket' => ['label' => __('Ticket', 'open-bio-links'), 'group' => 'general', 'svg' => self::svg_path('M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V8Zm8 1v2h2V9h-2Zm0 4v2h2v-2h-2Z')],
        ];
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::catalog());
    }

    public static function is_known(string $icon): bool
    {
        return $icon === 'none' || isset(self::catalog()[$icon]);
    }

    public static function svg(string $icon): string
    {
        $catalog = self::catalog();

        return $catalog[$icon]['svg'] ?? '';
    }

    public static function outline_svg(string $icon): string
    {
        $paths = [
            'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
            'facebook' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M14 8.5h2.2V5.8H14c-2.3 0-4 1.8-4 4.1V12H8v2.7h2V20h2.8v-5.3H15l.4-2.7h-2.6V10c0-.8.5-1.5 1.2-1.5Z"/>',
            'tiktok' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M14 4.2h1.8A5 5 0 0 0 20 8.4v2.1a7 7 0 0 1-4.2-1.4v5.7A5.2 5.2 0 1 1 9.4 9.7v2.2a3 3 0 1 0 2.3 2.9V4.2H14Z"/>',
            'website' => '<circle cx="12" cy="12" r="8.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="M3.8 12h16.4M12 3.8c2.2 2.4 3.3 5.2 3.3 8.2s-1.1 5.8-3.3 8.2c-2.2-2.4-3.3-5.2-3.3-8.2s1.1-5.8 3.3-8.2Z"/>',
            'email' => '<rect x="3.5" y="5.5" width="17" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="m4.2 7 7.8 5.4L19.8 7"/>',
            'youtube' => '<rect x="3" y="6.5" width="18" height="11" rx="3" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="currentColor" d="m10.2 9.4 5 2.6-5 2.6z"/>',
            'linkedin' => '<rect x="3.5" y="3.5" width="17" height="17" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="currentColor" d="M8 10.2h2V17H8zm1-3.3a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12.2 10.2H14v1c.4-.7 1.2-1.2 2.2-1.2 1.8 0 2.6 1.1 2.6 3.3V17h-2v-3.3c0-1.1-.4-1.7-1.3-1.7s-1.5.7-1.5 1.8V17h-2z"/>',
            'x' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M5 5h3.2l3.3 4.4L15.4 5H19l-5.3 6.2L19.2 19H16l-3.6-4.8L8.4 19H5l5.6-6.5z"/>',
            'whatsapp' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 4.2a7.8 7.8 0 0 0-6.7 11.8L4.4 19.6l3.7-.9A7.8 7.8 0 1 0 12 4.2Z"/>',
        ];

        if (!isset($paths[$icon])) {
            return '';
        }

        return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $paths[$icon] . '</svg>';
    }

    public static function render(string $icon): string
    {
        if ($icon === '' || $icon === 'none') {
            return '';
        }

        if (self::is_known($icon)) {
            return self::svg($icon);
        }

        return '<span class="obl-links__emoji">' . esc_html($icon) . '</span>';
    }

    public static function detect_from_url(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $lower = strtolower($url);
        if (str_starts_with($lower, 'mailto:')) {
            return 'email';
        }
        if (str_starts_with($lower, 'tel:')) {
            return 'phone';
        }

        $host = wp_parse_url($url, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return '';
        }

        $host = strtolower($host);
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $map = [
            'instagram.com' => 'instagram',
            'facebook.com' => 'facebook',
            'fb.com' => 'facebook',
            'fb.me' => 'facebook',
            'linkedin.com' => 'linkedin',
            'youtube.com' => 'youtube',
            'youtu.be' => 'youtube',
            'm.youtube.com' => 'youtube',
            'x.com' => 'x',
            'twitter.com' => 'x',
            'tiktok.com' => 'tiktok',
            'vm.tiktok.com' => 'tiktok',
            'wa.me' => 'whatsapp',
            'whatsapp.com' => 'whatsapp',
            'api.whatsapp.com' => 'whatsapp',
            'github.com' => 'github',
            'spotify.com' => 'spotify',
            'open.spotify.com' => 'spotify',
            'pinterest.com' => 'pinterest',
            'pin.it' => 'pinterest',
            't.me' => 'telegram',
            'telegram.me' => 'telegram',
            'telegram.org' => 'telegram',
            'threads.net' => 'threads',
        ];

        if (isset($map[$host])) {
            return $map[$host];
        }

        foreach ($map as $domain => $icon) {
            if (str_ends_with($host, '.' . $domain)) {
                return $icon;
            }
        }

        return '';
    }

    public static function sanitize(string $icon): string
    {
        $icon = trim($icon);
        if ($icon === '') {
            return '';
        }

        $key = sanitize_key($icon);
        if (self::is_known($key)) {
            return $key;
        }

        return sanitize_text_field($icon);
    }

    /**
     * @return array<string, string>
     */
    public static function social_hosts(): array
    {
        return [
            'instagram.com' => 'instagram',
            'facebook.com' => 'facebook',
            'fb.com' => 'facebook',
            'linkedin.com' => 'linkedin',
            'youtube.com' => 'youtube',
            'youtu.be' => 'youtube',
            'x.com' => 'x',
            'twitter.com' => 'x',
            'tiktok.com' => 'tiktok',
            'wa.me' => 'whatsapp',
            'whatsapp.com' => 'whatsapp',
            'github.com' => 'github',
            'spotify.com' => 'spotify',
            'pinterest.com' => 'pinterest',
            't.me' => 'telegram',
            'telegram.me' => 'telegram',
            'threads.net' => 'threads',
        ];
    }

    private static function svg_path(string $path): string
    {
        return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="' . $path . '"/></svg>';
    }
}
