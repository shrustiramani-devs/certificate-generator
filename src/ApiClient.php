<?php
declare(strict_types=1);

namespace CertApp;

class ApiClient
{
    /**
     * Fetch all prizes for a given entry ID from the competition API.
     * Returns raw decoded JSON array or empty array on failure.
     */
    public function fetchEntry(string $entryId, string $competition): array
    {
        $endpoints = \COMPETITION_APIS;
        $url = $endpoints[$competition] ?? null;

        if (!$url) {
            throw new \InvalidArgumentException("Unknown competition: $competition");
        }

        // Build query — same pattern as your existing JS
        $queryUrl = $url . '?entry_id=' . urlencode($entryId);

        $ctx = stream_context_create([
            'http' => [
                'timeout'        => 15,
                'ignore_errors'  => true,
                'method'         => 'GET',
            ],
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
            ],
        ]);

        $response = @file_get_contents($queryUrl, false, $ctx);
        if ($response === false) {
            return [];
        }

        $json = json_decode($response, true);
        if (!isset($json['success']) || !$json['success'] || empty($json['data'])) {
            return [];
        }

        return $json['data'];
    }
}
