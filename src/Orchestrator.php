<?php
declare(strict_types=1);

namespace CertApp;

class Orchestrator
{
    private CsvParser    $csvParser;
    private ApiClient    $apiClient;
    private PrizeRanker  $ranker;
    private PdfGenerator $pdfGen;
    private string       $competition;

    public function __construct(string $competition, string $wpPath)
    {
        $this->competition = $competition;
        $this->csvParser   = new CsvParser();
        $this->apiClient   = new ApiClient();
        $this->ranker      = new PrizeRanker();
        $this->pdfGen      = new PdfGenerator($wpPath);
    }

    /**
     * Main entry point.
     * Returns path to the ZIP file.
     */
    public function run(string $csvPath, callable $progress = null): string
    {
        $this->ensureDirs();

        // 1. Parse CSV → Attendee[]
        $attendees = $this->csvParser->parse($csvPath);
        $this->emit($progress, 'Parsed CSV: ' . count($attendees) . ' attendees');

        // 2. Fetch API for every entry ID → build PrizeRow[]
        $allRows = [];
        foreach ($attendees as $attendee) {
            foreach ($attendee->entryIds as $entryId) {
                $this->emit($progress, "Fetching entry $entryId ...");
                $apiData = $this->apiClient->fetchEntry($entryId, $this->competition);
                if (empty($apiData)) {
                    $this->emit($progress, "  No prizes found for $entryId");
                    continue;
                }
                $rows = $this->ranker->buildRows($attendee, $entryId, $apiData, $this->competition);
                $allRows = array_merge($allRows, $rows);
            }
        }

        if (empty($allRows)) {
            throw new \RuntimeException('No prize data found. Check entry IDs and competition selection.');
        }

        // 3. Sort for stage call order
        $sorted = $this->ranker->sortForStage($allRows);

        // 4. Assign sequence numbers
        $seq = 1;
        foreach ($sorted as $row) {
            $row->sequenceNumber = $seq++;
        }

        // 5. Build stage entries (grouped by attendee, preserving order)
        $stageEntries = $this->buildStageEntries($sorted);

        // 6. Build reception list (all unique attendees)
        $uniqueAttendees = array_values(array_unique(
            array_map(fn($r) => $r->attendee, $allRows),
            SORT_REGULAR
        ));

        // 7. Generate PDFs
        $runId   = date('Ymd_His') . '_' . strtolower($this->competition);
        $runDir  = OUTPUT_DIR . '/' . $runId;
        mkdir($runDir, 0755, true);

        $this->emit($progress, 'Generating reception list...');
        $this->pdfGen->generateReceptionList($uniqueAttendees, $runDir . '/reception_list.pdf');

        $this->emit($progress, 'Generating stage call list...');
        $this->pdfGen->generateStageList($stageEntries, $runDir . '/stage_call_list.pdf');

        $this->emit($progress, 'Generating ' . count($sorted) . ' certificates...');
        foreach ($sorted as $row) {
            $filename = sprintf('%s/%03d_%s_%s_%s_%s.pdf',
                $runDir,
                $row->sequenceNumber,
                $this->sanitize($row->attendee->surname),
                $this->sanitize($row->attendee->firstName),
                $this->sanitize($row->prize),
                $this->sanitize($row->category)
            );
            $this->pdfGen->generateCertificate($row, $filename);
            $this->emit($progress, "  Created: " . basename($filename));
        }

        // 8. Zip everything
        $zipPath = OUTPUT_DIR . '/' . $runId . '.zip';
        $this->createZip($runDir, $zipPath);
        $this->emit($progress, 'Done! ZIP created: ' . basename($zipPath));

        return $zipPath;
    }

    // ── Private ──────────────────────────────────────────────────────────────

    private function buildStageEntries(array $sortedRows): array
    {
        $entries = [];
        $seen    = [];

        foreach ($sortedRows as $row) {
            $key = $row->attendee->email . '|' . $row->attendee->fullName;
            if (!isset($seen[$key])) {
                $seen[$key]    = count($entries);
                $entries[]     = [
                    'attendee' => $row->attendee,
                    'seq'      => $row->sequenceNumber,
                    'prizes'   => [],
                ];
            }
            $entries[$seen[$key]]['prizes'][] = $row;
        }

        return $entries;
    }

    private function createZip(string $sourceDir, string $zipPath): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Cannot create ZIP: $zipPath");
        }
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($sourceDir));
        foreach ($files as $file) {
            if ($file->isDir()) continue;
            $zip->addFile($file->getPathname(), basename($file->getPathname()));
        }
        $zip->close();
    }

    private function sanitize(string $str): string
    {
        $str = preg_replace('/[^a-zA-Z0-9\-_]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }

    private function ensureDirs(): void
    {
        foreach ([OUTPUT_DIR, TMP_DIR] as $dir) {
            if (!is_dir($dir)) mkdir($dir, 0755, true);
        }
    }

    private function emit(?callable $cb, string $msg): void
    {
        if ($cb) ($cb)($msg);
    }
}
