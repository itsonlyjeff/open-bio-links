<?php
/**
 * Local QR code generation for the public page URL.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

final class OBL_QR
{
    public static function svg(string $data): string
    {
        self::load_library();

        $generator = new barcode_generator();

        return (string) $generator->render_svg('qr-m', $data, [
            'sf' => 6,
            'p' => 8,
            'bc' => '#FFFFFF',
            'cm' => '#111111',
        ]);
    }

    public static function png(string $data): string
    {
        self::load_library();

        $generator = new barcode_generator();
        $image = $generator->render_image('qr-m', $data, [
            'sf' => 8,
            'p' => 12,
            'bc' => 'FFFFFF',
            'cm' => '111111',
        ]);

        ob_start();
        imagepng($image);
        imagedestroy($image);

        return (string) ob_get_clean();
    }

    private static function load_library(): void
    {
        if (!class_exists('barcode_generator')) {
            require_once OBL_PATH . 'includes/lib/barcode.php';
        }
    }
}
