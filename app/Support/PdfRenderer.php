<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Response;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;

/**
 * Renders Bangla (Hind Siliguri OTL) and Arabic (Amiri RTL) PDFs cleanly via mPDF.
 */
final class PdfRenderer
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $mpdfConfig
     */
    public function renderView(string $view, array $data = [], array $mpdfConfig = []): string
    {
        $html = view($view, $data)->render();

        return $this->renderHtml($html, $mpdfConfig);
    }

    /**
     * @param  array<string, mixed>  $mpdfConfig
     */
    public function renderHtml(string $html, array $mpdfConfig = []): string
    {
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = (array) ($defaultConfig['fontDir'] ?? []);

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = (array) ($defaultFontConfig['fontdata'] ?? []);

        $customFontDir = resource_path('fonts');
        if (is_dir($customFontDir)) {
            $fontDirs[] = $customFontDir;
        }

        if (is_file($customFontDir.'/HindSiliguri-Regular.ttf')) {
            $fontData['hindsiliguri'] = [
                'R' => 'HindSiliguri-Regular.ttf',
                'B' => is_file($customFontDir.'/HindSiliguri-Bold.ttf')
                    ? 'HindSiliguri-Bold.ttf'
                    : 'HindSiliguri-Regular.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ];
        }

        // Arabic uses mPDF's native OTL-verified 'xbriyaz' font (avoiding GPOS Type 5 Format 3 issues in newer Amiri builds).
        $fontData['amiri'] = $fontData['xbriyaz'] ?? [
            'R' => 'XB Riyaz.ttf',
            'B' => 'XB RiyazBd.ttf',
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ];

        $tempDir = storage_path('app/mpdf-temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $mpdf = new Mpdf(array_merge([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => $tempDir,
            'fontDir' => $fontDirs,
            'fontdata' => $fontData,
            'default_font' => isset($fontData['hindsiliguri']) ? 'hindsiliguri' : 'freeserif',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'margin_top' => 14,
            'margin_bottom' => 14,
            'margin_left' => 12,
            'margin_right' => 12,
        ], $mpdfConfig));

        $mpdf->WriteHTML($html);

        return (string) $mpdf->Output('', 'S');
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $mpdfConfig
     */
    public function downloadView(string $view, array $data, string $filename, array $mpdfConfig = []): Response
    {
        $binary = $this->renderView($view, $data, $mpdfConfig);

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
