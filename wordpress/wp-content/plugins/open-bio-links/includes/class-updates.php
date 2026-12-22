<?php
/**
 * GitHub release updates for this plugin.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_Updates
{
    public static function boot(): void
    {
        $repository = self::repository_url();
        if ($repository === '') {
            return;
        }

        $library = OBL_PATH . 'includes/lib/plugin-update-checker/plugin-update-checker.php';
        if (!is_readable($library)) {
            return;
        }

        require_once $library;

        $checker = YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
            $repository,
            OBL_FILE,
            'open-bio-links'
        );

        $vcs = $checker->getVcsApi();
        if (is_object($vcs) && method_exists($vcs, 'enableReleaseAssets')) {
            $vcs->enableReleaseAssets('/open-bio-links\\.zip($|[?&#])/i');
        }

        $token = self::token();
        if ($token !== '') {
            $checker->setAuthentication($token);
        }
    }

    public static function repository_url(): string
    {
        if (defined('OBL_GITHUB_REPO') && is_string(OBL_GITHUB_REPO) && OBL_GITHUB_REPO !== '') {
            return OBL_GITHUB_REPO;
        }

        return 'https://github.com/itsonlyjeff/open-bio-links/';
    }

    private static function token(): string
    {
        if (defined('OBL_GITHUB_TOKEN') && is_string(OBL_GITHUB_TOKEN)) {
            return OBL_GITHUB_TOKEN;
        }

        return '';
    }
}
