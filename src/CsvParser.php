<?php
declare(strict_types=1);

namespace CertApp;

class CsvParser
{
    /**
     * Parse a CSV file path into Attendee objects.
     * Expected columns (case-insensitive): name/full name, email, entry id(s)
     * Entry IDs column may contain multiple IDs separated by comma or semicolon.
     *
     * @return Attendee[]
     */
    public function parse(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("CSV file not found: $filePath");
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \RuntimeException("Cannot open CSV file.");
        }

        // Read header row
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            throw new \RuntimeException("CSV file is empty or invalid.");
        }

        $header = array_map(fn($h) => strtolower(trim($h)), $header);

        $nameIdx    = $this->findColumn($header, ['name', 'full name', 'fullname', 'full_name']);
        $emailIdx   = $this->findColumn($header, ['email', 'e-mail', 'email address']);
        $entryIdx   = $this->findColumn($header, ['entry id', 'entry_id', 'entryid', 'entry ids', 'entries']);

        if ($nameIdx === null || $emailIdx === null || $entryIdx === null) {
            fclose($handle);
            throw new \RuntimeException(
                "CSV must have columns: Name, Email, Entry ID(s). Found: " . implode(', ', $header)
            );
        }

        $attendees = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) <= max($nameIdx, $emailIdx, $entryIdx)) continue;

            $name     = trim($row[$nameIdx]);
            $email    = trim($row[$emailIdx]);
            $entryRaw = trim($row[$entryIdx]);

            if (empty($name) || empty($email)) continue;

            // Support comma or semicolon separated entry IDs
            $entryIds = array_filter(array_map('trim', preg_split('/[,;]+/', $entryRaw)));

            if (empty($entryIds)) continue;

            $attendees[] = new Attendee($name, $email, array_values($entryIds));
        }

        fclose($handle);
        return $attendees;
    }

    private function findColumn(array $header, array $candidates): ?int
    {
        foreach ($candidates as $candidate) {
            $idx = array_search($candidate, $header);
            if ($idx !== false) return (int)$idx;
        }
        return null;
    }
}
