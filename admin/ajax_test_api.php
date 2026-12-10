<?php
// ===================================================
// BikersBond — AJAX API Test Endpoint
// ===================================================

require_once __DIR__ . '/../includes/admin_guard.php';

header('Content-Type: application/json');

$service = trim($_GET['service'] ?? '');
$key = trim($_GET['key'] ?? '');
$endpoint = trim($_GET['endpoint'] ?? '');

if ($service === 'gemini') {
    if (empty($key)) {
        echo json_encode(['success' => false, 'message' => 'No Gemini API key provided.']);
        exit;
    }

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . urlencode($key);
    $payload = json_encode([
        'contents' => [
            [
                'parts' => [
                    ['text' => 'Respond with the word "PONG" only.']
                ]
            ]
        ]
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($httpCode === 200) {
        echo json_encode(['success' => true, 'message' => 'Google Gemini 1.5 Flash API is authorized and responding.']);
    } else {
        $json = json_decode($response, true);
        $errMsg = $json['error']['message'] ?? ($curlErr ?: "HTTP Code: $httpCode");
        echo json_encode(['success' => false, 'message' => $errMsg]);
    }
    exit;
}

if ($service === 'olx') {
    if (empty($endpoint)) {
        $endpoint = 'https://www.olx.in/api/relevance/v2/search';
    }

    $testUrl = $endpoint . '?category=108&facet_only=false&query=motorcycle';
    $ch = curl_init($testUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    if (!empty($key)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $key,
            'X-RapidAPI-Key: ' . $key
        ]);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 400) {
        echo json_encode(['success' => true, 'message' => "OLX endpoint is reachable (HTTP $httpCode)."]);
    } else {
        echo json_encode(['success' => false, 'message' => "Endpoint returned HTTP $httpCode: " . ($curlErr ?: 'Check endpoint or key.')]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown service requested.']);

