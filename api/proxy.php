<?php
/**
 * Anthropic API proxy for the FeastFast Scrum simulator.
 *
 * Security notes:
 * - Keep the API key outside the web root whenever possible.
 * - Do not commit credentials to public repositories.
 */
// =============================================================
//  Anthropic API Proxy — for FeastFast Scrum Simulator
//  Save as: /var/www/html/scrum/api/proxy.php
//  NEVER commit this file to a public Git repository.
// =============================================================

// ── Your API key (or better: load from outside web root) ────
// $ANTHROPIC_KEY = 'sk-ant-YOUR-KEY-HERE';

// ── Optional: load from a file outside the web root ─────────
 $ANTHROPIC_KEY = trim(file_get_contents('../../claude-key.txt'));
 // URGENT - Move this out from the folder

// ── CORS: only allow your own server ────────────────────────
// Change to your actual domain in production
// $allowed_origin = 'http://localhost:5173'; // Vite dev server
$allowed_origin = 'https://scrummastery.toolsforteaching.co.uk';  // production

header("Access-Control-Allow-Origin: $allowed_origin");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// ── Rate limiting (simple per-IP, per-session) ───────────────
// Requires a writable /tmp directory; adjust path as needed.
session_start();
$_SESSION['req_count'] = ($_SESSION['req_count'] ?? 0) + 1;
if ($_SESSION['req_count'] > 60) {   // max 60 AI calls per session
    http_response_code(429);
    echo json_encode(['error' => 'Rate limit exceeded for this session']);
    exit;
}

// ── Read and validate the request body ──────────────────────
$body = file_get_contents('php://input');
$data = json_decode($body, true);

if (!$data || !isset($data['messages'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request body']);
    exit;
}

// ── Force safe model and token limit ────────────────────────
// Override whatever model the frontend requests for cost control.
// Use Haiku for cheapest cost (~$0.003 per full simulation run).
// Switch to claude-sonnet-4-6 for richer responses if budget allows.
$payload = [
    'model'      => 'claude-haiku-4-5-20251001',  // cheapest model
    'max_tokens' => 600,                           // cap output length
    'messages'   => $data['messages'],
];

if (isset($data['system'])) {
    $payload['system'] = $data['system'];
}

// ── Forward to Anthropic ─────────────────────────────────────
$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-api-key: ' . $ANTHROPIC_KEY,
        'anthropic-version: 2023-06-01',
    ],
    CURLOPT_TIMEOUT        => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    http_response_code(502);
    echo json_encode(['error' => 'Upstream connection failed']);
    exit;
}

http_response_code($httpCode);
echo $response;
