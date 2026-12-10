<?php
// ===================================================
// BikersBond — Google Gemini AI Motorcycle Specs Generator
// ===================================================

require_once __DIR__ . '/../includes/admin_guard.php';

header('Content-Type: application/json');

$query = trim($_GET['query'] ?? $_POST['query'] ?? '');
if (empty($query)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a motorcycle model name to search or generate.']);
    exit;
}

$apiKey = getSetting('gemini_api_key', '');

// If Gemini Key is configured, query Google Gemini REST API
if (!empty($apiKey)) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . urlencode($apiKey);

    $promptText = "You are a professional motorcycle database and e-commerce expert for Indian and global motorcycles.
Provide complete, accurate technical specifications and details for the motorcycle: '{$query}'.
Return ONLY a valid, raw JSON object without markdown, formatting tags, or backticks with these exact keys:
{
  \"bike_name\": \"Official model name\",
  \"brand\": \"Manufacturer brand (e.g. Royal Enfield, Yamaha, KTM, BMW, Honda, Kawasaki)\",
  \"category\": \"One of: Cruiser, Sports, Commuter, Adventure, Tourer\",
  \"price\": Ex-showroom price in INR as a clean float or integer number,
  \"stock\": 5,
  \"is_featured\": 1,
  \"engine\": \"Engine displacement (cc) and full technical details (e.g. 349 cc, Single Cylinder, 4-Stroke Air-Oil Cooled)\",
  \"max_power\": \"e.g. 20.2 bhp @ 6100 rpm\",
  \"max_torque\": \"e.g. 27 Nm @ 4000 rpm\",
  \"mileage\": \"e.g. 35.0 km/l\",
  \"fuel_capacity\": \"e.g. 13 Litres\",
  \"transmission\": \"e.g. 6-Speed with Assist & Slipper Clutch\",
  \"brakes\": \"e.g. Dual Channel ABS with Disc Brakes\",
  \"color\": \"Primary color combination\",
  \"description\": \"2 to 3 concise, exciting sentences highlighting design, aerodynamics, riding comfort, and technology.\",
  \"image_keyword\": \"Simple 2-word model name for photo search\"
}";

    $payload = json_encode([
        'contents' => [
            [
                'parts' => [
                    ['text' => $promptText]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.2,
            'topK' => 40,
            'topP' => 0.95
        ]
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $rawResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 && !empty($rawResponse)) {
        $json = json_decode($rawResponse, true);
        $candidateText = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';

        // Strip backticks or markdown if model returned any
        $cleaned = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($candidateText)));
        $bikeData = json_decode($cleaned, true);

        if (is_array($bikeData) && !empty($bikeData['bike_name'])) {
            // Find local photo fallback if any matches
            $cleanName = strtolower($bikeData['bike_name']);
            $matchedImg = 'assets/images/bikes/placeholder_bike.svg';

            $localPhotos = [
                'himalayan' => 'assets/images/bikes/bike_himalayan450.jpg',
                'mt-15'     => 'assets/images/bikes/bike_mt15.jpg',
                'mt 15'     => 'assets/images/bikes/bike_mt15.jpg',
                'classic'   => 'assets/images/bikes/bike_classic350.jpg',
                'hunter'    => 'assets/images/bikes/bike_hunter350.jpg',
                'speed 400' => 'assets/images/bikes/bike_speed400.jpg',
                'zx-10r'    => 'assets/images/bikes/bike_zx10r.jpg',
                'zx10r'     => 'assets/images/bikes/bike_zx10r.jpg',
                's 1000 rr' => 'assets/images/bikes/bike_s1000rr.jpg',
                's1000rr'   => 'assets/images/bikes/bike_s1000rr.jpg',
                'r15'       => 'assets/images/bikes/bike_r15v4.jpg',
                'ninja 400' => 'assets/images/bikes/bike_ninja400.jpg',
                'duke 390'  => 'assets/images/bikes/bike_ktm390.jpg',
                '390 duke'  => 'assets/images/bikes/bike_ktm390.jpg',
                'cb350'     => 'assets/images/bikes/bike_cb350.jpg',
                'g 310'     => 'assets/images/bikes/bike_bmwg310.jpg',
                'hayabusa'  => 'assets/images/bikes/bike_hayabusa.jpg',
                'gt 650'    => 'assets/images/bikes/bike_gt650.jpg',
                'x440'      => 'assets/images/bikes/bike_hdx440.jpg',
                'rr 310'    => 'assets/images/bikes/bike_rr310.jpg',
                'jawa'      => 'assets/images/bikes/bike_jawa42bobber.jpg',
                'ns200'     => 'assets/images/bikes/bike_ns200.jpg',
                'splendor'  => 'assets/images/bikes/bike_splendor.jpg'
            ];

            foreach ($localPhotos as $slug => $imgPath) {
                if (str_contains($cleanName, $slug)) {
                    $matchedImg = $imgPath;
                    break;
                }
            }
            $bikeData['image'] = $matchedImg;

            echo json_encode([
                'success' => true,
                'source'  => 'google_gemini',
                'message' => 'Specifications generated by Google Gemini 1.5 Flash AI',
                'data'    => $bikeData
            ]);
            exit;
        }
    }
}

// Fallback: If Gemini API key is not configured or query failed, search local catalog presets!
require_once __DIR__ . '/../config/database.php';
$searchLower = strtolower($query);

// Try local database or presets matching
$db = getDB();
$dbStmt = $db->prepare("SELECT * FROM bikes WHERE LOWER(bike_name) LIKE :q OR LOWER(brand) LIKE :q2 LIMIT 1");
$dbStmt->execute([':q' => "%$searchLower%", ':q2' => "%$searchLower%"]);
$existing = $dbStmt->fetch();

if ($existing) {
    // Fetch category name
    $cStmt = $db->prepare("SELECT category_name FROM categories WHERE id = :cid");
    $cStmt->execute([':cid' => $existing['category_id']]);
    $catName = $cStmt->fetchColumn() ?: 'Sports';

    $existing['category'] = $catName;
    echo json_encode([
        'success' => true,
        'source'  => 'local_database',
        'message' => empty($apiKey) ? 'Gemini API key not configured. Loaded matching specifications from catalog database.' : 'Specifications retrieved from showroom database.',
        'data'    => $existing
    ]);
    exit;
}

echo json_encode([
    'success' => false,
    'message' => empty($apiKey) 
        ? 'Gemini API Key is not set. Go to Admin -> API & AI Keys to add your key, or choose from the built-in presets.' 
        : 'Could not generate details for "' . $query . '". Please verify the model name or check your Gemini API quota.'
]);

