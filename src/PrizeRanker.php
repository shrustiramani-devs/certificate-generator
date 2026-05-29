<?php
declare(strict_types=1);

namespace CertApp;

class PrizeRanker
{
    /**
     * Build flat list of PrizeRows from API data for one attendee/entryId.
     * Returns PrizeRow[] — one per prize won.
     */
    public function buildRows(Attendee $attendee, string $entryId, array $apiData, string $competition): array
    {
        $hierarchy  = \PRIZE_HIERARCHY[$competition] ?? [];
        $templates  = \CERTIFICATE_TEMPLATES[$competition] ?? [];
        $rows = [];

        foreach ($apiData as $item) {
            $prizes = $this->extractPrizes($item);

            foreach ($prizes as $prize) {
                $prizeKey  = $this->normalizePrize($prize);
                $template  = $this->resolveTemplate($templates, $prize);
                if (!$template) continue; // No template = skip

                $rank = $this->getPrizeRank($hierarchy, $prize);

                $rows[] = new PrizeRow(
                    attendee:     $attendee,
                    entryId:      $entryId,
                    prize:        $prize,
                    category:     $item['winnerCategory']    ?? $item['hmentionCategory']    ?? '',
                    subCategory:  $item['winnerSubCategory'] ?? $item['hmentionSubCategory'] ?? '',
                    title:        $item['title']             ?? '',
                    discipline:   $item['discipline']        ?? '',
                    organization: $item['company']           ?? $item['university']          ?? '',
                    director:     $item['director']          ?? '',
                    year:         (string)($item['comp_year'] ?? date('Y')),
                    templateType: $template,
                    prizeRank:    $rank,
                );
            }
        }

        return $rows;
    }

    /**
     * Sort all PrizeRows for the stage list:
     * - Group by attendee (best prize of attendee determines position)
     * - Within attendee, sort prizes by rank
     */
    public function sortForStage(array $prizeRows): array
    {
        // Group by attendee
        $byAttendee = [];
        foreach ($prizeRows as $row) {
            $key = $row->attendee->email . '|' . $row->attendee->fullName;
            $byAttendee[$key][] = $row;
        }

        // Sort each attendee's prizes by rank
        foreach ($byAttendee as &$rows) {
            usort($rows, fn($a, $b) => $a->prizeRank <=> $b->prizeRank);
        }

        // Sort attendees by their best (lowest rank index) prize, then surname
        uasort($byAttendee, function ($aRows, $bRows) {
            $aBest = $aRows[0]->prizeRank;
            $bBest = $bRows[0]->prizeRank;
            if ($aBest !== $bBest) return $aBest <=> $bBest;
            return strcmp($aRows[0]->attendee->surname, $bRows[0]->attendee->surname);
        });

        // Flatten back to array
        $flat = [];
        foreach ($byAttendee as $rows) {
            foreach ($rows as $r) {
                $flat[] = $r;
            }
        }
        return $flat;
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function extractPrizes(array $item): array
    {
        $prizes = [];

        // winnerPrize (standard)
        if (!empty($item['winnerPrize'])) {
            $prizes[] = $item['winnerPrize'];
        }
        // specialwinPrize (e.g. "Interior Design of the Year")
        if (!empty($item['specialwinPrize'])) {
            $prizes[] = $item['specialwinPrize'];
        }
        // honorable mention
        if (!empty($item['hmid']) && empty($prizes)) {
            $prizes[] = 'Honorable Mention';
        }

        return array_unique($prizes);
    }

    private function getPrizeRank(array $hierarchy, string $prize): int
    {
        foreach ($hierarchy as $idx => $h) {
            if (stripos($prize, $h) !== false || stripos($h, $prize) !== false) {
                return $idx;
            }
        }
        return count($hierarchy); // unknown prizes go last
    }

    private function resolveTemplate(array $templates, string $prize): ?string
    {
        foreach ($templates as $key => $tpl) {
            if (stripos($prize, $key) !== false || stripos($key, $prize) !== false) {
                return $tpl;
            }
        }
        return null;
    }

    private function normalizePrize(string $prize): string
    {
        return trim($prize);
    }
}
