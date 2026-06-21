<?php
/**
 * Test Gemini API Response
 */

$GEMINI_API_KEY = "AIzaSyA4rLiB7a3h87S_W4_9W2jZTjtlTL4QVPk";

$url = "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=" . $GEMINI_API_KEY;

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => "Say 'Gemini API is working!'"]
            ]
        ]
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

echo "<h2>Testing Gemini API...</h2>";
echo "<pre>";

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "❌ CURL Error: " . curl_error($ch);
} else {
    echo "✅ API Response received\n\n";
    echo "Raw Response:\n";
    echo htmlspecialchars($response);
    echo "\n\n";
    
    $result = json_decode($response, true);
    echo "Parsed JSON:\n";
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n\n";
    
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        echo "✅ SUCCESS!\n";
        echo "Response: " . htmlspecialchars($result['candidates'][0]['content']['parts'][0]['text']);
    } elseif (isset($result['error'])) {
        echo "❌ API Error:\n";
        echo "Code: " . htmlspecialchars($result['error']['code']) . "\n";
        echo "Message: " . htmlspecialchars($result['error']['message']);
    } else {
        echo "❌ Unexpected response structure";
    }
}

curl_close($ch);

echo "</pre>";
?>
