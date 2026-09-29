<?php
declare(strict_types=1);

namespace App\Service;

use Cake\View\View;
use DateTimeInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use RuntimeException;

/** Produce a certificate from an explicit allowlist of non-sensitive display values. */
class CertificatePdfService
{
    /** No entity serialization, remote resources, embedded scripts, or public PDF cache. */
    public function render(
        string $learnerName,
        string $courseTitle,
        DateTimeInterface $completedAt,
        string $certificateCode,
    ): string {
        $view = new View();
        $view->disableAutoLayout();
        $view->set('template', (new CertificateTemplateService())->get());
        $view->set(compact('learnerName', 'courseTitle', 'completedAt', 'certificateCode'));

        $options = new Options();
        $options->setIsRemoteEnabled(false);
        $options->setIsPhpEnabled(false);
        $options->setIsJavascriptEnabled(false);
        $options->setDefaultFont('DejaVu Sans');
        $options->setTempDir(TMP);
        $options->setFontCache(CACHE);
        // Longer approved wording must still fit a single certificate sheet.
        foreach ([1.0, 0.85, 0.7, 0.55] as $pdfScale) {
            $view->set('pdfScale', $pdfScale);
            $pdf = new Dompdf($options);
            $pdf->setPaper('A4', 'landscape');
            $pdf->loadHtml($view->render('Certificates/pdf'), 'UTF-8');
            $pdf->render();
            if ($pdf->getCanvas()->get_page_count() === 1) {
                return $pdf->output();
            }
        }

        throw new RuntimeException('The certificate wording is too long to fit on one page.');
    }
}
