<?php

namespace App\Services;

use App\Models\SiteSetting;

class BarcodeService
{
    public const string DESIGN_KEY = 'barcode_design_json';

    public const string LABEL_DESIGN_KEY = 'shipping_label_design_json';

    /**
     * ISO/IEC 15417 Code 128 module width patterns (indices 0..106).
     *
     * @var array<int, string>
     */
    protected const array PATTERNS = [
        0 => '212222', 1 => '222122', 2 => '222221', 3 => '121223', 4 => '121322',
        5 => '131222', 6 => '122213', 7 => '122312', 8 => '132212', 9 => '221213',
        10 => '221312', 11 => '231212', 12 => '112232', 13 => '122132', 14 => '122231',
        15 => '113222', 16 => '123122', 17 => '123221', 18 => '223211', 19 => '221132',
        20 => '221231', 21 => '213212', 22 => '223112', 23 => '312131', 24 => '311222',
        25 => '321122', 26 => '321221', 27 => '312212', 28 => '322112', 29 => '322211',
        30 => '212123', 31 => '212321', 32 => '232121', 33 => '111323', 34 => '131123',
        35 => '131321', 36 => '112313', 37 => '132113', 38 => '132311', 39 => '211313',
        40 => '231113', 41 => '231311', 42 => '112133', 43 => '112331', 44 => '132131',
        45 => '113123', 46 => '113321', 47 => '133121', 48 => '313121', 49 => '211331',
        50 => '231131', 51 => '213113', 52 => '213311', 53 => '213131', 54 => '311123',
        55 => '311321', 56 => '331121', 57 => '312113', 58 => '312311', 59 => '332111',
        60 => '314111', 61 => '221411', 62 => '431111', 63 => '111224', 64 => '111422',
        65 => '121124', 66 => '121421', 67 => '141122', 68 => '141221', 69 => '112214',
        70 => '112412', 71 => '122114', 72 => '122411', 73 => '142112', 74 => '142211',
        75 => '241211', 76 => '221114', 77 => '413111', 78 => '241112', 79 => '134111',
        80 => '111242', 81 => '121142', 82 => '121241', 83 => '114212', 84 => '124112',
        85 => '124211', 86 => '411212', 87 => '421112', 88 => '421211', 89 => '212141',
        90 => '214121', 91 => '412121', 92 => '111143', 93 => '111341', 94 => '131141',
        95 => '114113', 96 => '114311', 97 => '411113', 98 => '411311', 99 => '113141',
        100 => '114131', 101 => '311141', 102 => '411131', 103 => '211412', 104 => '211214',
        105 => '211232', 106 => '2331112',
    ];

    /**
     * Full A-to-Z MS Word-style barcode sticker design defaults.
     *
     * @return array<string, mixed>
     */
    public static function defaultDesignConfig(): array
    {
        return [
            'width_mm' => 50,
            'height_mm' => 30,
            'padding_mm' => 2.5,
            'gap_mm' => 3,
            'border_style' => 'solid',
            'border_width' => 1,
            'border_color' => '#0f172a',
            'border_radius' => 3,
            'bg_color' => '#ffffff',
            'text_color' => '#0f172a',
            'bar_color' => '#000000',
            'brand_color' => '#0f172a',
            'price_color' => '#0f172a',
            'font_family' => 'mono',
            'text_align' => 'center',
            'barcode_prefix' => 'ZGO',
            'bar_height' => 34,
            'bar_width' => 1.4,
            'quiet_zone' => 8,
            'brand_text' => 'ZAGOTECHBD',
            'brand_size' => 9,
            'brand_bold' => true,
            'brand_italic' => false,
            'brand_uppercase' => true,
            'title_size' => 9,
            'title_bold' => true,
            'title_italic' => false,
            'code_size' => 9,
            'code_spacing' => 1.2,
            'code_bold' => true,
            'meta_size' => 8,
            'price_size' => 10,
            'price_bold' => true,
            'price_prefix' => '৳',
            'show_brand' => true,
            'show_title' => true,
            'show_barcode' => true,
            'show_code' => true,
            'show_sku' => true,
            'show_price' => true,
            'sheet_layout' => 'grid',
            'sheet_columns' => 3,
            'custom_note' => '',
        ];
    }

    /**
     * Retrieve saved barcode design merged with defaults.
     *
     * @return array<string, mixed>
     */
    public static function getDesignConfig(): array
    {
        $defaults = self::defaultDesignConfig();

        try {
            $raw = (string) SiteSetting::getValue(self::DESIGN_KEY, '');
            if ($raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_merge($defaults, $decoded);
                }
            }
        } catch (\Throwable) {
        }

        return $defaults;
    }

    /**
     * Sanitize and save custom MS Word-style barcode design config.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function saveDesignConfig(array $input): array
    {
        $current = self::getDesignConfig();
        $allowedFonts = ['mono', 'sans', 'serif', 'modern', 'condensed'];
        $allowedBorders = ['solid', 'dashed', 'dotted', 'none'];
        $allowedAligns = ['left', 'center', 'right'];
        $allowedLayouts = ['grid', 'thermal'];

        $hex = fn (mixed $val, string $fallback): string => is_string($val) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($val))
            ? strtolower(trim($val))
            : $fallback;

        $prefix = preg_replace('/[^A-Za-z0-9\-]/', '', trim((string) ($input['barcode_prefix'] ?? $current['barcode_prefix']))) ?? '';

        $merged = [
            'width_mm' => round(max(25, min(120, (float) ($input['width_mm'] ?? $current['width_mm']))), 1),
            'height_mm' => round(max(15, min(160, (float) ($input['height_mm'] ?? $current['height_mm']))), 1),
            'padding_mm' => round(max(0.5, min(12, (float) ($input['padding_mm'] ?? $current['padding_mm']))), 1),
            'gap_mm' => round(max(0, min(12, (float) ($input['gap_mm'] ?? $current['gap_mm']))), 1),
            'border_style' => in_array($input['border_style'] ?? $current['border_style'], $allowedBorders, true)
                ? (string) ($input['border_style'] ?? $current['border_style'])
                : 'solid',
            'border_width' => max(0, min(4, (int) ($input['border_width'] ?? $current['border_width']))),
            'border_color' => $hex($input['border_color'] ?? null, (string) $current['border_color']),
            'border_radius' => max(0, min(16, (int) ($input['border_radius'] ?? $current['border_radius']))),
            'bg_color' => $hex($input['bg_color'] ?? null, (string) $current['bg_color']),
            'text_color' => $hex($input['text_color'] ?? null, (string) $current['text_color']),
            'bar_color' => $hex($input['bar_color'] ?? null, (string) $current['bar_color']),
            'brand_color' => $hex($input['brand_color'] ?? null, (string) $current['brand_color']),
            'price_color' => $hex($input['price_color'] ?? null, (string) $current['price_color']),
            'font_family' => in_array($input['font_family'] ?? $current['font_family'], $allowedFonts, true)
                ? (string) ($input['font_family'] ?? $current['font_family'])
                : 'mono',
            'text_align' => in_array($input['text_align'] ?? $current['text_align'], $allowedAligns, true)
                ? (string) ($input['text_align'] ?? $current['text_align'])
                : 'center',
            'barcode_prefix' => $prefix !== '' ? strtoupper(substr($prefix, 0, 8)) : 'ZGO',
            'bar_height' => max(14, min(90, (int) ($input['bar_height'] ?? $current['bar_height']))),
            'bar_width' => round(max(0.8, min(3.0, (float) ($input['bar_width'] ?? $current['bar_width']))), 2),
            'quiet_zone' => max(4, min(16, (int) ($input['quiet_zone'] ?? $current['quiet_zone']))),
            'brand_text' => mb_substr(trim((string) ($input['brand_text'] ?? $current['brand_text'])), 0, 60),
            'brand_size' => max(6, min(20, (int) ($input['brand_size'] ?? $current['brand_size']))),
            'brand_bold' => filter_var($input['brand_bold'] ?? $current['brand_bold'], FILTER_VALIDATE_BOOLEAN),
            'brand_italic' => filter_var($input['brand_italic'] ?? $current['brand_italic'], FILTER_VALIDATE_BOOLEAN),
            'brand_uppercase' => filter_var($input['brand_uppercase'] ?? $current['brand_uppercase'], FILTER_VALIDATE_BOOLEAN),
            'title_size' => max(6, min(22, (int) ($input['title_size'] ?? $current['title_size']))),
            'title_bold' => filter_var($input['title_bold'] ?? $current['title_bold'], FILTER_VALIDATE_BOOLEAN),
            'title_italic' => filter_var($input['title_italic'] ?? $current['title_italic'], FILTER_VALIDATE_BOOLEAN),
            'code_size' => max(6, min(22, (int) ($input['code_size'] ?? $current['code_size']))),
            'code_spacing' => round(max(0, min(6, (float) ($input['code_spacing'] ?? $current['code_spacing']))), 1),
            'code_bold' => filter_var($input['code_bold'] ?? $current['code_bold'], FILTER_VALIDATE_BOOLEAN),
            'meta_size' => max(6, min(16, (int) ($input['meta_size'] ?? $current['meta_size']))),
            'price_size' => max(6, min(22, (int) ($input['price_size'] ?? $current['price_size']))),
            'price_bold' => filter_var($input['price_bold'] ?? $current['price_bold'], FILTER_VALIDATE_BOOLEAN),
            'price_prefix' => mb_substr((string) ($input['price_prefix'] ?? $current['price_prefix']), 0, 12),
            'show_brand' => filter_var($input['show_brand'] ?? $current['show_brand'], FILTER_VALIDATE_BOOLEAN),
            'show_title' => filter_var($input['show_title'] ?? $current['show_title'], FILTER_VALIDATE_BOOLEAN),
            'show_barcode' => filter_var($input['show_barcode'] ?? $current['show_barcode'], FILTER_VALIDATE_BOOLEAN),
            'show_code' => filter_var($input['show_code'] ?? $current['show_code'], FILTER_VALIDATE_BOOLEAN),
            'show_sku' => filter_var($input['show_sku'] ?? $current['show_sku'], FILTER_VALIDATE_BOOLEAN),
            'show_price' => filter_var($input['show_price'] ?? $current['show_price'], FILTER_VALIDATE_BOOLEAN),
            'sheet_layout' => in_array($input['sheet_layout'] ?? $current['sheet_layout'], $allowedLayouts, true)
                ? (string) ($input['sheet_layout'] ?? $current['sheet_layout'])
                : 'grid',
            'sheet_columns' => max(1, min(6, (int) ($input['sheet_columns'] ?? $current['sheet_columns']))),
            'custom_note' => mb_substr(trim((string) ($input['custom_note'] ?? $current['custom_note'])), 0, 80),
        ];

        SiteSetting::setMany([self::DESIGN_KEY => json_encode($merged)]);

        return $merged;
    }

    /**
     * Reset barcode design back to clean factory defaults.
     *
     * @return array<string, mixed>
     */
    public static function resetDesignConfig(): array
    {
        $defaults = self::defaultDesignConfig();
        SiteSetting::setMany([self::DESIGN_KEY => json_encode($defaults)]);

        return $defaults;
    }

    /**
     * Full A-to-Z Shipping Label design defaults.
     *
     * @return array<string, mixed>
     */
    public static function defaultLabelConfig(): array
    {
        return [
            'width_mm' => 100,
            'height_mm' => 145,
            'padding_mm' => 3.5,
            'border_style' => 'solid',
            'border_width' => 2,
            'border_color' => '#0f172a',
            'border_radius' => 6,
            'bg_color' => '#ffffff',
            'accent_color' => '#0f172a',
            'text_color' => '#0f172a',
            'bar_color' => '#000000',
            'font_family' => 'sans',
            'brand_text' => 'ZAGOTECHBD',
            'brand_size' => 16,
            'brand_bold' => true,
            'brand_italic' => true,
            'name_size' => 14,
            'phone_size' => 14,
            'addr_size' => 11,
            'cod_size' => 18,
            'table_size' => 10,
            'bar_height' => 42,
            'bar_width' => 1.55,
            'show_hotline' => true,
            'show_date' => true,
            'show_courier_badge' => true,
            'show_barcode' => true,
            'show_cod' => true,
            'show_order_number' => true,
            'show_items' => true,
            'show_sku' => true,
            'show_note' => true,
            'show_footer' => true,
            'footer_text' => 'zagotechbd.com',
            'default_layout' => 'thermal',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function getLabelConfig(): array
    {
        $defaults = self::defaultLabelConfig();

        try {
            $raw = (string) SiteSetting::getValue(self::LABEL_DESIGN_KEY, '');
            if ($raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_merge($defaults, $decoded);
                }
            }
        } catch (\Throwable) {
        }

        return $defaults;
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function saveLabelConfig(array $input): array
    {
        $current = self::getLabelConfig();
        $allowedFonts = ['sans', 'mono', 'serif', 'modern', 'condensed'];
        $allowedBorders = ['solid', 'dashed', 'dotted', 'none'];
        $allowedLayouts = ['thermal', 'a4'];

        $hex = fn (mixed $val, string $fallback): string => is_string($val) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($val))
            ? strtolower(trim($val))
            : $fallback;

        $merged = [
            'width_mm' => round(max(60, min(200, (float) ($input['width_mm'] ?? $current['width_mm']))), 1),
            'height_mm' => round(max(60, min(280, (float) ($input['height_mm'] ?? $current['height_mm']))), 1),
            'padding_mm' => round(max(1, min(12, (float) ($input['padding_mm'] ?? $current['padding_mm']))), 1),
            'border_style' => in_array($input['border_style'] ?? $current['border_style'], $allowedBorders, true)
                ? (string) ($input['border_style'] ?? $current['border_style'])
                : 'solid',
            'border_width' => max(0, min(4, (int) ($input['border_width'] ?? $current['border_width']))),
            'border_color' => $hex($input['border_color'] ?? null, (string) $current['border_color']),
            'border_radius' => max(0, min(16, (int) ($input['border_radius'] ?? $current['border_radius']))),
            'bg_color' => $hex($input['bg_color'] ?? null, (string) $current['bg_color']),
            'accent_color' => $hex($input['accent_color'] ?? null, (string) $current['accent_color']),
            'text_color' => $hex($input['text_color'] ?? null, (string) $current['text_color']),
            'bar_color' => $hex($input['bar_color'] ?? null, (string) $current['bar_color']),
            'font_family' => in_array($input['font_family'] ?? $current['font_family'], $allowedFonts, true)
                ? (string) ($input['font_family'] ?? $current['font_family'])
                : 'sans',
            'brand_text' => mb_substr(trim((string) ($input['brand_text'] ?? $current['brand_text'])), 0, 60) ?: 'ZAGOTECHBD',
            'brand_size' => max(10, min(28, (int) ($input['brand_size'] ?? $current['brand_size']))),
            'brand_bold' => filter_var($input['brand_bold'] ?? $current['brand_bold'], FILTER_VALIDATE_BOOLEAN),
            'brand_italic' => filter_var($input['brand_italic'] ?? $current['brand_italic'], FILTER_VALIDATE_BOOLEAN),
            'name_size' => max(10, min(24, (int) ($input['name_size'] ?? $current['name_size']))),
            'phone_size' => max(10, min(24, (int) ($input['phone_size'] ?? $current['phone_size']))),
            'addr_size' => max(8, min(18, (int) ($input['addr_size'] ?? $current['addr_size']))),
            'cod_size' => max(12, min(28, (int) ($input['cod_size'] ?? $current['cod_size']))),
            'table_size' => max(8, min(15, (int) ($input['table_size'] ?? $current['table_size']))),
            'bar_height' => max(20, min(80, (int) ($input['bar_height'] ?? $current['bar_height']))),
            'bar_width' => round(max(0.9, min(2.6, (float) ($input['bar_width'] ?? $current['bar_width']))), 2),
            'show_hotline' => filter_var($input['show_hotline'] ?? $current['show_hotline'], FILTER_VALIDATE_BOOLEAN),
            'show_date' => filter_var($input['show_date'] ?? $current['show_date'], FILTER_VALIDATE_BOOLEAN),
            'show_courier_badge' => filter_var($input['show_courier_badge'] ?? $current['show_courier_badge'], FILTER_VALIDATE_BOOLEAN),
            'show_barcode' => filter_var($input['show_barcode'] ?? $current['show_barcode'], FILTER_VALIDATE_BOOLEAN),
            'show_cod' => filter_var($input['show_cod'] ?? $current['show_cod'], FILTER_VALIDATE_BOOLEAN),
            'show_order_number' => filter_var($input['show_order_number'] ?? $current['show_order_number'], FILTER_VALIDATE_BOOLEAN),
            'show_items' => filter_var($input['show_items'] ?? $current['show_items'], FILTER_VALIDATE_BOOLEAN),
            'show_sku' => filter_var($input['show_sku'] ?? $current['show_sku'], FILTER_VALIDATE_BOOLEAN),
            'show_note' => filter_var($input['show_note'] ?? $current['show_note'], FILTER_VALIDATE_BOOLEAN),
            'show_footer' => filter_var($input['show_footer'] ?? $current['show_footer'], FILTER_VALIDATE_BOOLEAN),
            'footer_text' => mb_substr(trim((string) ($input['footer_text'] ?? $current['footer_text'])), 0, 80),
            'default_layout' => in_array($input['default_layout'] ?? $current['default_layout'], $allowedLayouts, true)
                ? (string) ($input['default_layout'] ?? $current['default_layout'])
                : 'thermal',
        ];

        SiteSetting::setMany([self::LABEL_DESIGN_KEY => json_encode($merged)]);

        return $merged;
    }

    /**
     * @return array<string, mixed>
     */
    public static function resetLabelConfig(): array
    {
        $defaults = self::defaultLabelConfig();
        SiteSetting::setMany([self::LABEL_DESIGN_KEY => json_encode($defaults)]);

        return $defaults;
    }

    public static function fontStack(string $fontKey): string
    {
        return match ($fontKey) {
            'sans' => "'Inter', 'Segoe UI', Arial, sans-serif",
            'serif' => "Georgia, 'Times New Roman', serif",
            'modern' => "'Segoe UI', Futura, 'Trebuchet MS', sans-serif",
            'condensed' => "'Arial Narrow', 'Roboto Condensed', Arial, sans-serif",
            default => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace',
        };
    }

    public static function formatProductCode(int $productId, ?string $prefix = null): string
    {
        if ($prefix === null) {
            $cfg = self::getDesignConfig();
            $prefix = (string) ($cfg['barcode_prefix'] ?? 'ZGO');
        }

        $cleanPrefix = preg_replace('/[^A-Za-z0-9\-]/', '', trim($prefix)) ?? '';
        if ($cleanPrefix === '') {
            $cleanPrefix = 'ZGO';
        }

        return strtoupper($cleanPrefix).str_pad((string) $productId, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Encode ASCII text into Code 128B symbol indices.
     *
     * @return array<int, int>
     */
    public function encodeCode128B(string $value): array
    {
        $clean = preg_replace('/[^\x20-\x7E]/', '', trim($value)) ?? '';
        if ($clean === '') {
            $clean = '0';
        }

        $symbols = [104];
        $checksum = 104;
        $length = strlen($clean);

        for ($i = 0; $i < $length; $i++) {
            $code = ord($clean[$i]) - 32;
            $symbols[] = $code;
            $checksum += $code * ($i + 1);
        }

        $symbols[] = $checksum % 103;
        $symbols[] = 106;

        return $symbols;
    }

    /**
     * Render a crisp offline-ready Code 128B SVG barcode with full color/size customization.
     */
    public function renderSvg(
        string $value,
        int $height = 44,
        float $barWidth = 1.6,
        bool $showText = true,
        string $barColor = '#000000',
        string $bgColor = '#ffffff',
        int $quietZone = 8,
    ): string {
        $clean = preg_replace('/[^\x20-\x7E]/', '', trim($value)) ?? '';
        if ($clean === '') {
            return '';
        }

        $symbols = $this->encodeCode128B($clean);
        $x = max(4, $quietZone);
        $rects = [];

        foreach ($symbols as $symbolIndex) {
            $pattern = self::PATTERNS[$symbolIndex];
            $len = strlen($pattern);
            for ($i = 0; $i < $len; $i++) {
                $width = (int) $pattern[$i];
                if ($i % 2 === 0) {
                    $rects[] = sprintf(
                        '<rect x="%s" y="0" width="%s" height="%d"/>',
                        rtrim(rtrim(number_format($x * $barWidth, 2, '.', ''), '0'), '.'),
                        rtrim(rtrim(number_format($width * $barWidth, 2, '.', ''), '0'), '.'),
                        $height
                    );
                }
                $x += $width;
            }
        }

        $totalWidth = ($x + max(4, $quietZone)) * $barWidth;
        $textBlockHeight = $showText ? 15 : 0;
        $svgHeight = $height + $textBlockHeight;
        $escapedText = htmlspecialchars($clean, ENT_QUOTES, 'UTF-8');
        $safeBar = preg_match('/^#[0-9a-fA-F]{6}$/', $barColor) ? $barColor : '#000000';
        $safeBg = preg_match('/^#[0-9a-fA-F]{6}$/', $bgColor) ? $bgColor : '#ffffff';

        $textSvg = $showText
            ? sprintf(
                '<text x="%s" y="%d" text-anchor="middle" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" font-size="11" font-weight="700" fill="%s" letter-spacing="1">%s</text>',
                rtrim(rtrim(number_format($totalWidth / 2, 2, '.', ''), '0'), '.'),
                $height + 12,
                $safeBar,
                $escapedText
            )
            : '';

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %s %d" width="100%%" height="%d" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Barcode %s" style="display:block;margin:0 auto;max-width:100%%;background:%s;"><g fill="%s">%s</g>%s</svg>',
            rtrim(rtrim(number_format($totalWidth, 2, '.', ''), '0'), '.'),
            $svgHeight,
            $svgHeight,
            $escapedText,
            $safeBg,
            $safeBar,
            implode('', $rects),
            $textSvg
        );
    }
}
