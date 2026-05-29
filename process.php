<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/mpdf/vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/src/' . str_replace(['CertApp\\', '\\'], ['', '/'], $class) . '.php';
    if (file_exists($file)) require_once $file;
});

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── API Test — NO auth required, read-only diagnostic ────────────────────────
if ($action === 'test') {
    header('Content-Type: application/json');
    $competition = $_GET['competition'] ?? '';
    $entryId     = $_GET['entry_id']    ?? '';

    if (!$competition || !$entryId) {
        echo json_encode(['error' => 'Usage: ?action=test&competition=IDA&entry_id=9-56299-24']);
        exit;
    }

    $endpoints = \COMPETITION_APIS;
    $url = $endpoints[$competition] ?? null;
    if (!$url) {
        echo json_encode(['error' => "Unknown competition: $competition"]);
        exit;
    }

    $results = [];
    foreach (['id', 'entry_id'] as $param) {
        $queryUrl = $url . '?' . $param . '=' . urlencode($entryId);
        $ctx = stream_context_create([
            'http' => ['timeout' => 15, 'ignore_errors' => true],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $raw = @file_get_contents($queryUrl, false, $ctx);
        $results[$param] = [
            'url'      => $queryUrl,
            'response' => $raw ? json_decode($raw, true) : 'NO RESPONSE / CONNECTION FAILED',
        ];
    }

    echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Auth check for all other actions ─────────────────────────────────────────
if (empty($_SESSION['logged_in'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

// ── Download ZIP ──────────────────────────────────────────────────────────────
if ($action === 'download') {
    $zip  = basename($_GET['file'] ?? '');
    $path = OUTPUT_DIR . '/' . $zip;
    if (!file_exists($path) || !str_ends_with($zip, '.zip')) {
        http_response_code(404); echo 'File not found'; exit;
    }
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $zip . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

// ── Process (Server-Sent Events stream) ──────────────────────────────────────
if ($action === 'process') {
    $competition = trim($_POST['competition'] ?? '');
    $wpPath      = trim($_POST['wp_path']     ?? '');

    if (!array_key_exists($competition, \COMPETITION_APIS)) {
        sendEvent('error', 'Invalid competition selected.');
        exit;
    }

    if (empty($_FILES['csv']['tmp_name'])) {
        sendEvent('error', 'No CSV file uploaded.');
        exit;
    }

    $csvTmp = $_FILES['csv']['tmp_name'];

    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no');
    ob_implicit_flush(true);
    if (ob_get_level()) ob_end_flush();

    try {
        $orch    = new \CertApp\Orchestrator($competition, $wpPath);
        $zipPath = $orch->run($csvTmp, function (string $msg) {
            sendEvent('progress', $msg);
        });
        sendEvent('done', basename($zipPath));
    } catch (\Throwable $e) {
        sendEvent('error', $e->getMessage());
    }
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unknown action']);

function sendEvent(string $type, string $data): void
{
    echo "event: $type\n";
    echo 'data: ' . json_encode($data) . "\n\n";
    flush();
}