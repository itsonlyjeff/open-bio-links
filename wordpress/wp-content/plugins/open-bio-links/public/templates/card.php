<?php
/**
 * Bio links card.
 *
 * @var array<string, mixed> $settings
 * @var list<array<string, mixed>> $links
 * @var list<array{platform: string, url: string}> $socials
 * @var string $logo_url
 * @var string $theme
 * @var bool $standalone
 * @var array{text: string, url: string}|null $banner
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$name = (string) ($settings['name'] ?? '');
$bio = (string) ($settings['bio'] ?? '');
$banner = $banner ?? null;
?>
<div class="obl-page obl-theme-<?php echo esc_attr($theme); ?><?php echo $standalone ? ' obl-page--standalone' : ' obl-page--embed'; ?> <?php echo esc_attr(OBL_Settings::pattern_class()); ?>" style="<?php echo esc_attr(OBL_Frontend::inline_style_vars()); ?>">
    <main class="obl-card">
        <?php if (is_array($banner) && $banner['text'] !== '') : ?>
            <?php if ($banner['url'] !== '') : ?>
                <a class="obl-banner" href="<?php echo esc_url($banner['url']); ?>"><?php echo esc_html($banner['text']); ?></a>
            <?php else : ?>
                <p class="obl-banner"><?php echo esc_html($banner['text']); ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($logo_url !== '') : ?>
            <img class="obl-card__logo" src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($name); ?>">
        <?php endif; ?>

        <?php if ($name !== '') : ?>
            <h1 class="obl-card__name"><?php echo esc_html($name); ?></h1>
        <?php endif; ?>

        <?php if ($bio !== '') : ?>
            <p class="obl-card__bio"><?php echo esc_html($bio); ?></p>
        <?php endif; ?>

        <?php if ($socials !== []) : ?>
            <ul class="obl-socials">
                <?php foreach ($socials as $social) : ?>
                    <li>
                        <a class="obl-socials__link" href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener noreferrer">
                            <span class="screen-reader-text"><?php echo esc_html(OBL_Frontend::social_label($social['platform'])); ?></span>
                            <?php echo OBL_Frontend::social_icon($social['platform']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($links !== []) : ?>
            <ul class="obl-links">
                <?php foreach ($links as $link) : ?>
                    <li>
                        <a class="obl-links__item<?php echo !empty($link['featured']) ? ' obl-links__item--featured' : ''; ?>" href="<?php echo esc_url(OBL_Links::click_url($link)); ?>">
                            <?php
                            $icon = (string) $link['icon'];
                            if ($icon === '' && (string) $link['url'] !== '') {
                                $icon = OBL_Icons::detect_from_url((string) $link['url']);
                            }
                            $thumbnail_url = OBL_Links::thumbnail_url($link);
                            $use_brand_badge = in_array($icon, ['tiktok', 'facebook'], true);
                            $icon_html = $use_brand_badge || $thumbnail_url === '' ? OBL_Icons::render($icon) : '';
                            ?>
                            <?php if ($thumbnail_url !== '' && !$use_brand_badge) : ?>
                                <span class="obl-links__thumb">
                                    <img src="<?php echo esc_url($thumbnail_url); ?>" alt="">
                                </span>
                            <?php elseif ($icon_html !== '') : ?>
                                <span class="obl-links__icon obl-links__icon--<?php echo esc_attr($icon); ?>" aria-hidden="true"><?php echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                            <?php else : ?>
                                <span class="obl-links__icon obl-links__icon--empty" aria-hidden="true"></span>
                            <?php endif; ?>
                            <span class="obl-links__title">
                                <?php if (!empty($link['featured'])) : ?>
                                    <span class="obl-links__badge"><?php echo esc_html__('Featured', 'open-bio-links'); ?></span>
                                <?php endif; ?>
                                <?php echo esc_html((string) $link['title']); ?>
                                <?php if ((string) ($link['subtitle'] ?? '') !== '') : ?>
                                    <span class="obl-links__subtitle"><?php echo esc_html((string) $link['subtitle']); ?></span>
                                <?php endif; ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="obl-card__empty"><?php echo esc_html__('No links published yet.', 'open-bio-links'); ?></p>
        <?php endif; ?>
    </main>
</div>
