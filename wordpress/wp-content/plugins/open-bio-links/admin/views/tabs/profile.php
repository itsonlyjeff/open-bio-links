<?php
/**
 * Profile tab.
 *
 * @var array<string, mixed> $settings
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$logo_id = absint($settings['logo_id'] ?? 0);
$logo_url = OBL_Settings::logo_url('thumbnail');
$socials = is_array($settings['socials'] ?? null) ? $settings['socials'] : [];
$platforms = OBL_Settings::social_platforms();
?>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="obl-profile-form">
    <input type="hidden" name="action" value="obl_save_profile">
    <?php wp_nonce_field('obl_save_profile'); ?>

    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><label for="obl-name"><?php echo esc_html__('Organization name', 'open-bio-links'); ?></label></th>
            <td><input class="regular-text" type="text" id="obl-name" name="name" value="<?php echo esc_attr((string) $settings['name']); ?>"></td>
        </tr>
        <tr>
            <th scope="row"><label for="obl-bio"><?php echo esc_html__('Bio', 'open-bio-links'); ?></label></th>
            <td><textarea class="large-text" rows="4" id="obl-bio" name="bio"><?php echo esc_textarea((string) $settings['bio']); ?></textarea></td>
        </tr>
        <tr>
            <th scope="row"><?php echo esc_html__('Logo', 'open-bio-links'); ?></th>
            <td>
                <input type="hidden" id="obl-logo-id" name="logo_id" value="<?php echo esc_attr((string) $logo_id); ?>">
                <div class="obl-logo-preview" id="obl-logo-preview">
                    <?php if ($logo_url !== '') : ?>
                        <img src="<?php echo esc_url($logo_url); ?>" alt="">
                    <?php endif; ?>
                </div>
                <button type="button" class="button" id="obl-choose-logo"><?php echo esc_html__('Choose logo', 'open-bio-links'); ?></button>
                <button type="button" class="button" id="obl-remove-logo"><?php echo esc_html__('Remove logo', 'open-bio-links'); ?></button>
            </td>
        </tr>
    </table>

    <h2><?php echo esc_html__('Announcement', 'open-bio-links'); ?></h2>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><?php echo esc_html__('Banner', 'open-bio-links'); ?></th>
            <td>
                <label>
                    <input type="checkbox" name="banner_enabled" value="1" <?php checked(!empty($settings['banner_enabled'])); ?>>
                    <?php echo esc_html__('Show an announcement banner on the public page', 'open-bio-links'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="obl-banner-text"><?php echo esc_html__('Banner text', 'open-bio-links'); ?></label></th>
            <td><input class="regular-text" type="text" id="obl-banner-text" name="banner_text" value="<?php echo esc_attr((string) ($settings['banner_text'] ?? '')); ?>"></td>
        </tr>
        <tr>
            <th scope="row"><label for="obl-banner-url"><?php echo esc_html__('Banner link', 'open-bio-links'); ?></label></th>
            <td><input class="regular-text" type="text" id="obl-banner-url" name="banner_url" value="<?php echo esc_attr((string) ($settings['banner_url'] ?? '')); ?>" placeholder="https://"></td>
        </tr>
        <tr>
            <th scope="row"><label for="obl-banner-starts"><?php echo esc_html__('Show from', 'open-bio-links'); ?></label></th>
            <td><input type="datetime-local" id="obl-banner-starts" name="banner_starts_at" value="<?php echo esc_attr(OBL_Settings::datetime_local_value((string) ($settings['banner_starts_at'] ?? ''))); ?>"></td>
        </tr>
        <tr>
            <th scope="row"><label for="obl-banner-ends"><?php echo esc_html__('Show until', 'open-bio-links'); ?></label></th>
            <td><input type="datetime-local" id="obl-banner-ends" name="banner_ends_at" value="<?php echo esc_attr(OBL_Settings::datetime_local_value((string) ($settings['banner_ends_at'] ?? ''))); ?>"></td>
        </tr>
    </table>

    <h2><?php echo esc_html__('Social links', 'open-bio-links'); ?></h2>
    <p><?php echo esc_html__('Leave a URL empty to hide that network.', 'open-bio-links'); ?></p>
    <table class="form-table" role="presentation">
        <?php foreach ($platforms as $index => $platform) :
            $current = '';
            foreach ($socials as $social) {
                if (($social['platform'] ?? '') === $platform) {
                    $current = (string) ($social['url'] ?? '');
                    break;
                }
            }
            ?>
            <tr>
                <th scope="row"><label for="obl-social-<?php echo esc_attr($platform); ?>"><?php echo esc_html(OBL_Frontend::social_label($platform)); ?></label></th>
                <td>
                    <input type="hidden" name="socials[<?php echo esc_attr((string) $index); ?>][platform]" value="<?php echo esc_attr($platform); ?>">
                    <input class="regular-text" type="text" id="obl-social-<?php echo esc_attr($platform); ?>" name="socials[<?php echo esc_attr((string) $index); ?>][url]" value="<?php echo esc_attr($current); ?>" placeholder="<?php echo $platform === 'email' ? 'hello@example.org' : 'https://'; ?>">
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php submit_button(__('Save profile', 'open-bio-links')); ?>
</form>
