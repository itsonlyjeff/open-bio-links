<?php
/**
 * Statistics tab.
 *
 * @var list<array<string, mixed>> $links
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$period = isset($_GET['period']) ? sanitize_key(wp_unslash((string) $_GET['period'])) : '30'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$days = match ($period) {
    '7' => 7,
    'all' => 0,
    default => 30,
};
$report = OBL_Analytics::report($days);
$export_url = wp_nonce_url(admin_url('admin-post.php?action=obl_export_stats&period=' . $period), 'obl_export_stats');
?>
<p><?php echo esc_html__('Clicks are counted without storing IP addresses or user agents.', 'open-bio-links'); ?></p>
<p><?php echo esc_html__('Repeated clicks on the same link within one minute count once. Clicks older than two years are removed automatically.', 'open-bio-links'); ?></p>

<ul class="subsubsub">
    <li><a href="<?php echo esc_url(admin_url('admin.php?page=open-bio-links&tab=stats&period=7')); ?>" class="<?php echo $period === '7' ? 'current' : ''; ?>"><?php echo esc_html__('Last 7 days', 'open-bio-links'); ?></a> |</li>
    <li><a href="<?php echo esc_url(admin_url('admin.php?page=open-bio-links&tab=stats&period=30')); ?>" class="<?php echo $days === 30 ? 'current' : ''; ?>"><?php echo esc_html__('Last 30 days', 'open-bio-links'); ?></a> |</li>
    <li><a href="<?php echo esc_url(admin_url('admin.php?page=open-bio-links&tab=stats&period=all')); ?>" class="<?php echo $period === 'all' ? 'current' : ''; ?>"><?php echo esc_html__('All time', 'open-bio-links'); ?></a></li>
</ul>

<div class="obl-stats-summary">
    <p><strong><?php echo esc_html__('Page views', 'open-bio-links'); ?>:</strong> <?php echo esc_html((string) $report['views']); ?></p>
    <p><strong><?php echo esc_html__('Total clicks', 'open-bio-links'); ?>:</strong> <?php echo esc_html((string) $report['clicks']); ?></p>
    <p><strong><?php echo esc_html__('Click-through rate', 'open-bio-links'); ?>:</strong> <?php echo esc_html((string) $report['ctr']); ?>%</p>
</div>

<p>
    <a class="button" href="<?php echo esc_url($export_url); ?>"><?php echo esc_html__('Export CSV', 'open-bio-links'); ?></a>
</p>

<h2><?php echo esc_html__('Sources', 'open-bio-links'); ?></h2>
<table class="widefat striped">
    <thead>
        <tr>
            <th><?php echo esc_html__('Source', 'open-bio-links'); ?></th>
            <th><?php echo esc_html__('Page views', 'open-bio-links'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($report['by_source'] === []) : ?>
            <tr><td colspan="2"><?php echo esc_html__('No page views yet.', 'open-bio-links'); ?></td></tr>
        <?php else : ?>
            <?php foreach ($report['by_source'] as $source => $count) : ?>
                <tr>
                    <td><?php echo esc_html(OBL_Analytics::source_label((string) $source)); ?></td>
                    <td><?php echo esc_html((string) $count); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<h2><?php echo esc_html__('Links', 'open-bio-links'); ?></h2>
<table class="widefat striped">
    <thead>
        <tr>
            <th><?php echo esc_html__('Link', 'open-bio-links'); ?></th>
            <th><?php echo esc_html__('URL', 'open-bio-links'); ?></th>
            <th><?php echo esc_html__('Clicks', 'open-bio-links'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($links === []) : ?>
            <tr><td colspan="3"><?php echo esc_html__('No links yet.', 'open-bio-links'); ?></td></tr>
        <?php else : ?>
            <?php foreach ($links as $link) : ?>
                <tr>
                    <td><?php echo esc_html((string) $link['title']); ?></td>
                    <td><?php echo esc_html((string) $link['url']); ?></td>
                    <td><?php echo esc_html((string) ($report['by_link'][$link['id']] ?? 0)); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
