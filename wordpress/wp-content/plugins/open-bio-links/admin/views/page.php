<?php
/**
 * Admin page shell.
 *
 * @var string $tab
 * @var array<string, string> $tabs
 * @var array<string, mixed> $settings
 * @var list<array<string, mixed>> $links
 * @var string $public_url
 * @var bool $updated
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap obl-admin">
    <h1><?php echo esc_html__('Bio Links', 'open-bio-links'); ?></h1>
    <p class="obl-admin__intro">
        <?php echo esc_html__('Manage the public link page for your organization.', 'open-bio-links'); ?>
        <a href="<?php echo esc_url($public_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php echo esc_html__('View public page', 'open-bio-links'); ?>
        </a>
    </p>

    <?php if ($updated) : ?>
        <div class="notice notice-success is-dismissible"><p><?php echo esc_html__('Changes saved.', 'open-bio-links'); ?></p></div>
    <?php endif; ?>

    <nav class="nav-tab-wrapper obl-admin__tabs">
        <?php foreach ($tabs as $id => $label) : ?>
            <a class="nav-tab <?php echo $tab === $id ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=open-bio-links&tab=' . $id)); ?>">
                <?php echo esc_html($label); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="obl-admin__panel">
        <?php
        $view = OBL_PATH . 'admin/views/tabs/' . $tab . '.php';
        if (is_readable($view)) {
            include $view;
        }
        ?>
    </div>
</div>
