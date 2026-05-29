<?php
declare(strict_types=1);

namespace CertApp;

class PdfGenerator
{
    private string $wpPath;

    public function __construct(string $wpPath)
    {
        $this->wpPath = rtrim($wpPath, '/');
    }

    /**
     * Generate one certificate PDF for a PrizeRow.
     * Returns the path to the saved PDF file.
     */
    public function generateCertificate(PrizeRow $row, string $outputPath): string
    {
        $mpdf = $this->createMpdf($row->templateType);

        // Build item_meta_data array matching your existing template format
        $item_meta_data = [
            ['key' => 'Year',         'value' => $row->year],
            ['key' => 'Prize',        'value' => $row->prize],
            ['key' => 'Category',     'value' => $row->category],
            ['key' => 'Sub Category', 'value' => $row->subCategory],
            ['key' => 'Organization', 'value' => $row->organization],
            ['key' => 'Title',        'value' => $row->title],
            ['key' => 'Lead Design',  'value' => $row->director],
            ['key' => 'Discipline',   'value' => $row->discipline],
            ['key' => 'Dedication',   'value' => ''],
        ];

        $product_id   = 0;
        $order        = null;
        $item         = null;
        $product_name = '';
        $type         = $row->templateType;
        $seq          = $row->sequenceNumber;

        // Render the template
        ob_start();
        extract(compact('item_meta_data','product_id','order','item','product_name','type'));
        $tplFile = $this->wpPath . '/' . $type . '.php';
        if (file_exists($tplFile)) {
            include $tplFile;
        } else {
            // Fallback: generic certificate HTML
            echo $this->genericCertHtml($row);
        }
        $html = ob_get_clean();

        // Inject sequence number (tiny, light grey, top-right corner)
        $seqHtml = sprintf(
            '<div style="position:fixed;top:4mm;right:4mm;font-size:7px;color:#cccccc;font-family:helvetica;">%03d</div>',
            $seq
        );
        $html = str_ireplace('</body>', $seqHtml . '</body>', $html);
        if (!str_contains($html, '</body>')) {
            $html .= $seqHtml;
        }

        // IPA footer
        $ipaTypes = ['IPA-1st-subcategory-winner','IPA-2nd-subcategory-winner','IPA-3rd-subcategory-winner',
                     'IPA-honorable-mention','IPA-official-selection','IPA-photographer-of-the-year','IPA'];
        if (in_array($type, $ipaTypes)) {
            $mpdf->SetHTMLFooter('<table width="100%" style="padding-bottom:30px;"><tr>
                <td align="center" style="font-size:11px;color:#7a7a7a;font-weight:bold;">PHOTOAWARDS.COM</td>
            </tr></table>');
        }

        $mpdf->WriteHTML($html);
        $mpdf->Output($outputPath, \Mpdf\Output\Destination::FILE);

        return $outputPath;
    }

    /**
     * Generate Reception list PDF.
     */
    public function generateReceptionList(array $attendees, string $outputPath): string
    {
        // Sort alphabetically by surname
        usort($attendees, fn($a, $b) => strcmp($a->surname, $b->surname));

        $mpdf = $this->createListMpdf();
        $mpdf->WriteHTML($this->receptionListHtml($attendees));
        $mpdf->Output($outputPath, \Mpdf\Output\Destination::FILE);
        return $outputPath;
    }

    /**
     * Generate Stage call-order list PDF.
     * $stageEntries = [ ['attendee'=>Attendee, 'prizes'=>[PrizeRow,...], 'seq'=>N], ... ]
     */
    public function generateStageList(array $stageEntries, string $outputPath): string
    {
        $mpdf = $this->createListMpdf();
        $mpdf->WriteHTML($this->stageListHtml($stageEntries));
        $mpdf->Output($outputPath, \Mpdf\Output\Destination::FILE);
        return $outputPath;
    }

    // ── Private ──────────────────────────────────────────────────────────────

    private function createMpdf(string $type): \Mpdf\Mpdf
    {
        $isOpal   = in_array($type, \OPAL_LANDSCAPE_TYPES);
        $isPlaque = isset(\PLAQUE_FORMATS[$type]);

        $certFormat  = [200, 300];
        $opalFormat  = [300, 200];

        $cfg = [
            'mode'             => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
            'useAdobeCJK'      => true,
            'format'           => $isPlaque ? \PLAQUE_FORMATS[$type] : ($isOpal ? $opalFormat : $certFormat),
            'margin_left'      => 0, 'margin_right'  => 0,
            'margin_top'       => 0, 'margin_bottom' => 0,
            'margin_header'    => 0, 'margin_footer' => 0,
            'tempDir'          => TMP_DIR,
            'img_dpi'          => 96,
            'fontDir'          => [],  // use built-in mPDF fonts only
            'fontdata'         => [],
        ];

        if (str_starts_with($type, 'EPDA')) {
            $cfg['default_font'] = 'helveticab';
        } elseif (str_starts_with($type, 'IDA')) {
            $cfg['default_font'] = 'dejavusanscondensedb';
        } elseif (str_starts_with($type, 'IPA') || str_starts_with($type, 'ipa')) {
            $cfg['default_font'] = 'lato';
        } else {
            $cfg['default_font'] = 'helvetica';
        }

        $mpdf = new \Mpdf\Mpdf($cfg);
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont   = true;
        $mpdf->useAdobeCJK      = true;
        $mpdf->SHYlang     = '';
        $mpdf->SHYleftmin  = 999;
        $mpdf->SHYrightmin = 999;

        return $mpdf;
    }

    private function createListMpdf(): \Mpdf\Mpdf
    {
        return new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'margin_left'   => 15, 'margin_right'  => 15,
            'margin_top'    => 15, 'margin_bottom' => 15,
            'tempDir'       => TMP_DIR,
            'default_font'  => 'helvetica',
        ]);
    }

    private function receptionListHtml(array $attendees): string
    {
        $rows = '';
        foreach ($attendees as $a) {
            $ids  = implode(', ', $a->entryIds);
            $rows .= '<tr><td>' . htmlspecialchars($a->fullName) . '</td>'
                   . '<td>' . htmlspecialchars($a->email) . '</td>'
                   . '<td>' . htmlspecialchars($ids) . '</td></tr>';
        }
        return <<<HTML
        <html><head><style>
        body{font-family:helvetica;font-size:11px;}
        h1{font-size:16px;margin-bottom:10px;}
        table{width:100%;border-collapse:collapse;}
        th{background:#333;color:#fff;padding:6px 8px;text-align:left;}
        td{padding:5px 8px;border-bottom:1px solid #ddd;}
        tr:nth-child(even) td{background:#f9f9f9;}
        </style></head><body>
        <h1>Reception Check-in List</h1>
        <table>
          <tr><th>Name</th><th>Email</th><th>Entry IDs</th></tr>
          $rows
        </table>
        </body></html>
        HTML;
    }

    private function stageListHtml(array $stageEntries): string
    {
        $rows = '';
        foreach ($stageEntries as $entry) {
            $a      = $entry['attendee'];
            $seq    = $entry['seq'];
            $prizes = $entry['prizes'];
            $prizeList = implode('<br>', array_map(
                fn($p) => htmlspecialchars($p->prize . ' — ' . $p->category),
                $prizes
            ));
            $rows .= '<tr>'
                   . '<td style="text-align:center;font-weight:bold;">' . $seq . '</td>'
                   . '<td>' . htmlspecialchars($a->fullName) . '</td>'
                   . '<td>' . $prizeList . '</td>'
                   . '</tr>';
        }
        return <<<HTML
        <html><head><style>
        body{font-family:helvetica;font-size:11px;}
        h1{font-size:16px;margin-bottom:10px;}
        table{width:100%;border-collapse:collapse;}
        th{background:#333;color:#fff;padding:6px 8px;text-align:left;}
        td{padding:5px 8px;border-bottom:1px solid #ddd;vertical-align:top;}
        tr:nth-child(even) td{background:#f9f9f9;}
        </style></head><body>
        <h1>Stage Call Order</h1>
        <table>
          <tr><th>#</th><th>Name</th><th>Prizes (highest first)</th></tr>
          $rows
        </table>
        </body></html>
        HTML;
    }

    private function genericCertHtml(PrizeRow $row): string
    {
        $a = $row->attendee;
        return '<html><body style="font-family:helvetica;text-align:center;padding-top:80px;">'
             . '<h1>' . htmlspecialchars($row->prize) . '</h1>'
             . '<h2>' . htmlspecialchars($a->fullName) . '</h2>'
             . '<p>' . htmlspecialchars($row->category) . '</p>'
             . '<p>' . htmlspecialchars($row->title) . '</p>'
             . '<p>' . htmlspecialchars($row->year) . '</p>'
             . '</body></html>';
    }
}
