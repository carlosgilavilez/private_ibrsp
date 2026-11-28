<?php

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\File;

class PrayerPdf
{
    public function render(string $html): string
    {
        $temporary = storage_path('app/private/pdf-temp');
        File::ensureDirectoryExists($temporary, 0750);
        $options = new Options([
            'defaultFont' => 'DejaVu Sans',
            'defaultMediaType' => 'print',
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isJavascriptEnabled' => false,
            'chroot' => public_path(),
            'tempDir' => $temporary,
            'fontCache' => $temporary,
        ]);
        $pdf = new Dompdf($options);
        $pdf->setPaper('A4');
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();
        $font = $pdf->getFontMetrics()->getFont('DejaVu Sans');
        $pdf->getCanvas()->page_text(46, 810, '{PAGE_NUM} / {PAGE_COUNT}', $font, 8, [0.39, 0.43, 0.40]);

        return $pdf->output();
    }
}
