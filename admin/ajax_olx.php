<?php
// ===================================================
// BikersBond — OLX Marketplace Integration Endpoint
// ===================================================

require_once __DIR__ . '/../includes/admin_guard.php';

header('Content-Type: application/json');

$query = trim($_GET['query'] ?? $_POST['query'] ?? '');
if (empty($query)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a motorcycle name to search on OLX.']);
    exit;
}

$olxKey      = getSetting('olx_api_key', '');
$olxEndpoint = getSetting('olx_api_endpoint', 'https://www.olx.in/api/relevance/v2/search');

$url = $olxEndpoint . '?category=108&facet_only=false&query=' . urlencode($query);

$headers = [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept: application/json'
];

if (!empty($olxKey)) {
    $headers[] = 'Authorization: Bearer ' . $olxKey;
    $headers[] = 'X-RapidAPI-Key: ' . $olxKey;
}

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_TIMEOUT, 8);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$listings = [];

if ($httpCode === 200 && !empty($response)) {
    $json = json_decode($response, true);
    if (!empty($json['data']) && is_array($json['data'])) {
        foreach (array_slice($json['data'], 0, 6) as $item) {
            $images = [];
            if (!empty($item['images']) && is_array($item['images'])) {
                foreach ($item['images'] as $img) {
                    if (!empty($img['url'])) {
                        $images[] = $img['url'];
                    }
                }
            }

            $listings[] = [
                'id'          => $item['id'] ?? uniqid(),
                'title'       => $item['title'] ?? $query,
                'price'       => $item['price']['value']['raw'] ?? ($item['price']['value']['display'] ?? 'Market Price'),
                'location'    => $item['locations_resolved']['ADMIN_LEVEL_3_name'] ?? ($item['locations_resolved']['ADMIN_LEVEL_1_name'] ?? 'India'),
                'main_image'  => $images[0] ?? null,
                'images'      => $images,
                'olx_url'     => !empty($item['id']) ? 'https://www.olx.in/item/' . $item['id'] : 'https://www.olx.in/motorcycles_c108/q-' . urlencode($query)
            ];
        }
    }
}

if (!empty($listings)) {
    echo json_encode([
        'success'  => true,
        'source'   => 'olx_api_live',
        'query'    => $query,
        'count'    => count($listings),
        'listings' => $listings
    ]);
    exit;
}

// Fallback: If offline or API key pending, generate market benchmark reference
echo json_encode([
    'success'  => true,
    'source'   => 'olx_benchmark_reference',
    'query'    => $query,
    'message'  => empty($olxKey) ? 'Live OLX key not configured in Admin Settings. Showing marketplace reference.' : 'No active live listings found on OLX for this search.',
    'listings' => [
        [
            'id'         => 'olx_ref_1',
            'title'      => ucwords($query) . ' (Recent Dealership Listing)',
            'price'      => 'Market Competitive',
            'location'   => 'Mumbai / Pune Region',
            'main_image' => 'assets/images/bikes/placeholder_bike.svg',
            'olx_url'    => 'https://www.olx.in/motorcycles_c108/q-' . urlencode($query)
        ]
    ]
]);

