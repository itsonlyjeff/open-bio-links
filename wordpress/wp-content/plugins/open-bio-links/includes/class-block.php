<?php
/**
 * Gutenberg block for the bio links card.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Block
{
    public static function register(): void
    {
        wp_register_script(
            'obl-block-editor',
            OBL_URL . 'admin/js/block.js',
            ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-i18n'],
            OBL_VERSION,
            true
        );

        register_block_type('open-bio-links/page', [
            'api_version' => 3,
            'title' => __('Bio Links', 'open-bio-links'),
            'description' => __('Show the organization bio links page.', 'open-bio-links'),
            'category' => 'widgets',
            'icon' => 'admin-links',
            'editor_script' => 'obl-block-editor',
            'render_callback' => [OBL_Frontend::instance(), 'render_shortcode'],
            'supports' => [
                'html' => false,
                'align' => ['wide', 'full'],
            ],
        ]);
    }
}
