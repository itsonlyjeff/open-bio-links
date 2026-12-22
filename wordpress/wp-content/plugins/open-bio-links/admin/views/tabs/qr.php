<?php
/**
 * QR tab.
 *
 * @var string $public_url
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$svg_url = wp_nonce_url(admin_url('admin-post.php?action=obl_download_qr&format=svg'), 'obl_download_qr');
$png_url = wp_nonce_url(admin_url('admin-post.php?action=obl_download_qr&format=png'), 'obl_download_qr');
$qr_target = OBL_Analytics::tracked_public_url();
?>
<p><?php echo esc_html__('Share this QR code so visitors can open the public bio page.', 'open-bio-links'); ?></p>
<p><code><?php echo esc_html($qr_target); ?></code></p>

<div class="obl-qr-preview">
    <?php echo OBL_QR::svg($qr_target); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>

<p>
    <a class="button button-primary" href="<?php echo esc_url($svg_url); ?>"><?php echo esc_html__('Download SVG', 'open-bio-links'); ?></a>
    <a class="button" href="<?php echo esc_url($png_url); ?>"><?php echo esc_html__('Download PNG', 'open-bio-links'); ?></a>
</p>
