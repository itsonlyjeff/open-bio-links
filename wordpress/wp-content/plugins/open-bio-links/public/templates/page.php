<?php
/**
 * Standalone public document.
 *
 * @var array<string, mixed> $settings
 * @var string $theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$frontend = OBL_Frontend::instance();
$share = OBL_Frontend::share_meta();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html($share['title']); ?></title>
    <meta name="description" content="<?php echo esc_attr($share['description']); ?>">
    <meta name="theme-color" content="<?php echo esc_attr($share['color']); ?>">
    <link rel="canonical" href="<?php echo esc_url($share['url']); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc_attr($share['title']); ?>">
    <meta property="og:description" content="<?php echo esc_attr($share['description']); ?>">
    <meta property="og:url" content="<?php echo esc_url($share['url']); ?>">
    <?php if ($share['image'] !== '') : ?>
        <meta property="og:image" content="<?php echo esc_url($share['image']); ?>">
        <link rel="icon" href="<?php echo esc_url($share['image']); ?>">
        <link rel="apple-touch-icon" href="<?php echo esc_url($share['image']); ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?php echo $share['image'] !== '' ? 'summary_large_image' : 'summary'; ?>">
    <meta name="twitter:title" content="<?php echo esc_attr($share['title']); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($share['description']); ?>">
    <?php wp_head(); ?>
</head>
<body class="obl-standalone obl-theme-<?php echo esc_attr($theme); ?>" style="<?php echo esc_attr(OBL_Frontend::inline_style_vars()); ?>">
    <?php echo $frontend->card_html(true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    <aside class="obl-mobile-qr">
        <p><?php echo esc_html__('View on mobile', 'open-bio-links'); ?></p>
        <a href="<?php echo esc_url(OBL_Analytics::tracked_public_url()); ?>">
            <?php
            $qr_svg = OBL_QR::svg(OBL_Analytics::tracked_public_url());
            echo preg_replace('/<\?xml[^>]*\?>/', '', $qr_svg) ?? $qr_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>
        </a>
    </aside>
    <?php wp_footer(); ?>
</body>
</html>
