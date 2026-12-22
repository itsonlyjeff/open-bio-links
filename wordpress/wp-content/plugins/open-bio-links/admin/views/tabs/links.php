<?php
/**
 * Links tab.
 *
 * @var list<array<string, mixed>> $links
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$render_icon_button = static function (string $icon, string $name) : void {
    $preview = $icon !== '' ? OBL_Icons::render($icon) : '<span class="obl-icon-button__placeholder">+</span>';
    ?>
    <div class="obl-icon-field">
        <span><?php echo esc_html__('Icon', 'open-bio-links'); ?></span>
        <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($icon); ?>" class="obl-icon-input">
        <button type="button" class="button obl-icon-button" aria-label="<?php echo esc_attr__('Choose icon', 'open-bio-links'); ?>">
            <?php echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </button>
    </div>
    <?php
};

$render_thumbnail_field = static function (int $thumbnail_id, string $name) : void {
    $thumbnail_url = $thumbnail_id > 0 ? wp_get_attachment_image_url($thumbnail_id, 'thumbnail') : '';
    ?>
    <div class="obl-thumb-field">
        <span><?php echo esc_html__('Thumbnail', 'open-bio-links'); ?></span>
        <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) $thumbnail_id); ?>" class="obl-thumb-input">
        <button type="button" class="button obl-thumb-button" aria-label="<?php echo esc_attr__('Choose thumbnail', 'open-bio-links'); ?>">
            <?php if (is_string($thumbnail_url) && $thumbnail_url !== '') : ?>
                <img src="<?php echo esc_url($thumbnail_url); ?>" alt="">
            <?php else : ?>
                <span class="obl-icon-button__placeholder">+</span>
            <?php endif; ?>
        </button>
        <button type="button" class="button-link obl-thumb-clear" <?php echo $thumbnail_id > 0 ? '' : 'hidden'; ?>><?php echo esc_html__('Remove', 'open-bio-links'); ?></button>
    </div>
    <?php
};
?>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="obl-links-form">
    <input type="hidden" name="action" value="obl_save_links">
    <?php wp_nonce_field('obl_save_links'); ?>

    <p><?php echo esc_html__('Drag links to change their order. Social media URLs get their logo automatically. For other links, choose an icon.', 'open-bio-links'); ?></p>

    <ul class="obl-link-list" id="obl-link-list">
        <?php foreach ($links as $index => $link) : ?>
            <?php
            $icon = (string) $link['icon'];
            if ($icon === '') {
                $icon = OBL_Icons::detect_from_url((string) $link['url']);
            }
            if ($icon === 'none') {
                $icon = '';
            }
            ?>
            <li class="obl-link-item">
                <span class="obl-link-item__handle dashicons dashicons-menu" aria-hidden="true"></span>
                <input type="hidden" name="obl_links[<?php echo esc_attr((string) $index); ?>][id]" value="<?php echo esc_attr((string) $link['id']); ?>">
                <label>
                    <span><?php echo esc_html__('Title', 'open-bio-links'); ?></span>
                    <input type="text" name="obl_links[<?php echo esc_attr((string) $index); ?>][title]" value="<?php echo esc_attr((string) $link['title']); ?>" required>
                </label>
                <label>
                    <span><?php echo esc_html__('URL', 'open-bio-links'); ?></span>
                    <input type="text" class="obl-link-url" name="obl_links[<?php echo esc_attr((string) $index); ?>][url]" value="<?php echo esc_attr((string) $link['url']); ?>" required>
                </label>
                <?php $render_icon_button($icon, 'obl_links[' . $index . '][icon]'); ?>
                <?php $render_thumbnail_field((int) ($link['thumbnail_id'] ?? 0), 'obl_links[' . $index . '][thumbnail_id]'); ?>
                <label class="obl-link-item__enabled">
                    <input type="checkbox" name="obl_links[<?php echo esc_attr((string) $index); ?>][enabled]" value="1" <?php checked(!empty($link['enabled'])); ?>>
                    <?php echo esc_html__('Enabled', 'open-bio-links'); ?>
                </label>
                <button type="button" class="button-link-delete obl-link-item__remove"><?php echo esc_html__('Remove', 'open-bio-links'); ?></button>
                <div class="obl-link-item__extra">
                    <label class="obl-link-item__enabled">
                        <input type="checkbox" class="obl-link-featured" name="obl_links[<?php echo esc_attr((string) $index); ?>][featured]" value="1" <?php checked(!empty($link['featured'])); ?>>
                        <?php echo esc_html__('Featured', 'open-bio-links'); ?>
                    </label>
                    <label>
                        <span><?php echo esc_html__('Subtitle', 'open-bio-links'); ?></span>
                        <input type="text" name="obl_links[<?php echo esc_attr((string) $index); ?>][subtitle]" value="<?php echo esc_attr((string) ($link['subtitle'] ?? '')); ?>">
                    </label>
                    <label>
                        <span><?php echo esc_html__('Show from', 'open-bio-links'); ?></span>
                        <input type="datetime-local" name="obl_links[<?php echo esc_attr((string) $index); ?>][starts_at]" value="<?php echo esc_attr(OBL_Settings::datetime_local_value((string) ($link['starts_at'] ?? ''))); ?>">
                    </label>
                    <label>
                        <span><?php echo esc_html__('Show until', 'open-bio-links'); ?></span>
                        <input type="datetime-local" name="obl_links[<?php echo esc_attr((string) $index); ?>][ends_at]" value="<?php echo esc_attr(OBL_Settings::datetime_local_value((string) ($link['ends_at'] ?? ''))); ?>">
                    </label>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <template id="obl-link-template">
        <li class="obl-link-item">
            <span class="obl-link-item__handle dashicons dashicons-menu" aria-hidden="true"></span>
            <input type="hidden" data-name="id" value="">
            <label>
                <span><?php echo esc_html__('Title', 'open-bio-links'); ?></span>
                <input type="text" data-name="title" required>
            </label>
            <label>
                <span><?php echo esc_html__('URL', 'open-bio-links'); ?></span>
                <input type="text" class="obl-link-url" data-name="url" required>
            </label>
            <div class="obl-icon-field">
                <span><?php echo esc_html__('Icon', 'open-bio-links'); ?></span>
                <input type="hidden" data-name="icon" value="" class="obl-icon-input">
                <button type="button" class="button obl-icon-button" aria-label="<?php echo esc_attr__('Choose icon', 'open-bio-links'); ?>">
                    <span class="obl-icon-button__placeholder">+</span>
                </button>
            </div>
            <div class="obl-thumb-field">
                <span><?php echo esc_html__('Thumbnail', 'open-bio-links'); ?></span>
                <input type="hidden" data-name="thumbnail_id" value="0" class="obl-thumb-input">
                <button type="button" class="button obl-thumb-button" aria-label="<?php echo esc_attr__('Choose thumbnail', 'open-bio-links'); ?>">
                    <span class="obl-icon-button__placeholder">+</span>
                </button>
                <button type="button" class="button-link obl-thumb-clear" hidden><?php echo esc_html__('Remove', 'open-bio-links'); ?></button>
            </div>
            <label class="obl-link-item__enabled">
                <input type="checkbox" data-name="enabled" value="1" checked>
                <?php echo esc_html__('Enabled', 'open-bio-links'); ?>
            </label>
            <button type="button" class="button-link-delete obl-link-item__remove"><?php echo esc_html__('Remove', 'open-bio-links'); ?></button>
            <div class="obl-link-item__extra">
                <label class="obl-link-item__enabled">
                    <input type="checkbox" class="obl-link-featured" data-name="featured" value="1">
                    <?php echo esc_html__('Featured', 'open-bio-links'); ?>
                </label>
                <label>
                    <span><?php echo esc_html__('Subtitle', 'open-bio-links'); ?></span>
                    <input type="text" data-name="subtitle">
                </label>
                <label>
                    <span><?php echo esc_html__('Show from', 'open-bio-links'); ?></span>
                    <input type="datetime-local" data-name="starts_at">
                </label>
                <label>
                    <span><?php echo esc_html__('Show until', 'open-bio-links'); ?></span>
                    <input type="datetime-local" data-name="ends_at">
                </label>
            </div>
        </li>
    </template>

    <p>
        <button type="button" class="button" id="obl-add-link"><?php echo esc_html__('Add link', 'open-bio-links'); ?></button>
        <?php submit_button(__('Save links', 'open-bio-links'), 'primary', 'submit', false); ?>
    </p>
</form>

<div class="obl-icon-picker" id="obl-icon-picker" hidden>
    <div class="obl-icon-picker__dialog" role="dialog" aria-modal="true" aria-labelledby="obl-icon-picker-title">
        <div class="obl-icon-picker__header">
            <h2 id="obl-icon-picker-title"><?php echo esc_html__('Choose icon', 'open-bio-links'); ?></h2>
            <button type="button" class="button-link obl-icon-picker__close"><?php echo esc_html__('Close', 'open-bio-links'); ?></button>
        </div>
        <p class="obl-icon-picker__group-label"><?php echo esc_html__('Social media', 'open-bio-links'); ?></p>
        <div class="obl-icon-picker__grid" data-group="social"></div>
        <p class="obl-icon-picker__group-label"><?php echo esc_html__('Other icons', 'open-bio-links'); ?></p>
        <div class="obl-icon-picker__grid" data-group="general"></div>
        <p>
            <button type="button" class="button obl-icon-picker__clear"><?php echo esc_html__('No icon', 'open-bio-links'); ?></button>
        </p>
    </div>
</div>
