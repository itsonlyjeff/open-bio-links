<?php
/**
 * Settings tab.
 *
 * @var array<string, mixed> $settings
 * @var string $public_url
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="obl_save_settings">
    <?php wp_nonce_field('obl_save_settings'); ?>

    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><label for="obl-slug"><?php echo esc_html__('Page slug', 'open-bio-links'); ?></label></th>
            <td>
                <input class="regular-text" type="text" id="obl-slug" name="slug" value="<?php echo esc_attr((string) $settings['slug']); ?>">
                <p class="description"><?php echo esc_html__('The public page is available at this path, for example /links.', 'open-bio-links'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php echo esc_html__('Homepage', 'open-bio-links'); ?></th>
            <td>
                <label>
                    <input type="checkbox" name="use_as_homepage" value="1" <?php checked(!empty($settings['use_as_homepage'])); ?>>
                    <?php echo esc_html__('Show the bio page as the site homepage', 'open-bio-links'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php echo esc_html__('UTM tags', 'open-bio-links'); ?></th>
            <td>
                <label>
                    <input type="checkbox" name="append_utm" value="1" <?php checked(!empty($settings['append_utm'])); ?>>
                    <?php echo esc_html__('Add UTM tags to outgoing links', 'open-bio-links'); ?>
                </label>
                <p>
                    <label for="obl-utm-source"><?php echo esc_html__('UTM source', 'open-bio-links'); ?></label><br>
                    <input class="regular-text" type="text" id="obl-utm-source" name="utm_source" value="<?php echo esc_attr((string) ($settings['utm_source'] ?? 'biolinks')); ?>">
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php echo esc_html__('Public URL', 'open-bio-links'); ?></th>
            <td><a href="<?php echo esc_url($public_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($public_url); ?></a></td>
        </tr>
        <tr>
            <th scope="row"><?php echo esc_html__('Shortcode', 'open-bio-links'); ?></th>
            <td>
                <code id="obl-shortcode">[open_bio_links]</code>
                <button type="button" class="button" id="obl-copy-shortcode"><?php echo esc_html__('Copy', 'open-bio-links'); ?></button>
                <p class="description"><?php echo esc_html__('You can also insert the Bio Links block in the editor.', 'open-bio-links'); ?></p>
            </td>
        </tr>
    </table>

    <?php submit_button(__('Save settings', 'open-bio-links')); ?>
</form>
