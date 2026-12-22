<?php
/**
 * Appearance tab.
 *
 * @var array<string, mixed> $settings
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$theme = (string) ($settings['theme'] ?? 'light');
$accent = (string) ($settings['accent_color'] ?? '#1d4ed8');
$background = (string) ($settings['background_color'] ?? '#f4f6f8');
$pattern = OBL_Settings::pattern();
$pattern_labels = [
    'none' => __('None', 'open-bio-links'),
    'dots' => __('Dots', 'open-bio-links'),
    'grid' => __('Grid', 'open-bio-links'),
    'diagonal' => __('Diagonal', 'open-bio-links'),
    'waves' => __('Waves', 'open-bio-links'),
    'plus' => __('Plus', 'open-bio-links'),
    'morph' => __('Morph', 'open-bio-links'),
];
?>
<div class="obl-appearance">
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="obl-appearance__form">
        <input type="hidden" name="action" value="obl_save_appearance">
        <?php wp_nonce_field('obl_save_appearance'); ?>

        <fieldset>
            <legend><?php echo esc_html__('Theme', 'open-bio-links'); ?></legend>
            <div class="obl-theme-grid">
                <?php foreach (OBL_Settings::themes() as $theme_id) : ?>
                    <label class="obl-theme-card">
                        <input type="radio" name="theme" value="<?php echo esc_attr($theme_id); ?>" <?php checked($theme, $theme_id); ?>>
                        <span><?php echo esc_html(ucfirst($theme_id)); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="obl-accent"><?php echo esc_html__('Accent color', 'open-bio-links'); ?></label></th>
                <td><input type="color" id="obl-accent" name="accent_color" value="<?php echo esc_attr($accent); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="obl-background"><?php echo esc_html__('Background color', 'open-bio-links'); ?></label></th>
                <td><input type="color" id="obl-background" name="background_color" value="<?php echo esc_attr($background); ?>"></td>
            </tr>
        </table>

        <fieldset>
            <legend><?php echo esc_html__('Background pattern', 'open-bio-links'); ?></legend>
            <div class="obl-pattern-grid">
                <?php foreach (OBL_Icons::patterns() as $pattern_id) : ?>
                    <label class="obl-pattern-card obl-pattern-<?php echo esc_attr($pattern_id); ?>">
                        <input type="radio" name="background_pattern" value="<?php echo esc_attr($pattern_id); ?>" <?php checked($pattern, $pattern_id); ?>>
                        <span><?php echo esc_html($pattern_labels[$pattern_id] ?? $pattern_id); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <?php submit_button(__('Save appearance', 'open-bio-links')); ?>
    </form>

    <div class="obl-appearance__preview">
        <h2><?php echo esc_html__('Preview', 'open-bio-links'); ?></h2>
        <div class="obl-preview-frame <?php echo esc_attr(OBL_Settings::pattern_class()); ?>" id="obl-preview-frame" data-theme="<?php echo esc_attr($theme); ?>" style="<?php echo esc_attr(OBL_Frontend::inline_style_vars()); ?>">
            <?php echo OBL_Frontend::instance()->card_html(false); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    </div>
</div>
