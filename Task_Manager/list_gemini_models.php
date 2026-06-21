<?php
/**
 * List available Gemini models
 */

$GEMINI_API_KEY = "AIzaSyA4rLiB7a3h87S_W4_9W2jZTjtlTL4QVPk";

$url = "https://generativelanguage.googleapis.com/v1/models?key=" . $GEMINI_API_KEY;

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

echo "<h2>Available Gemini Models</h2>";
echo "<pre>";

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "❌ CURL Error: " . curl_error($ch);
} else {
    $result = json_decode($response, true);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
    if (isset($result['models'])) {
        echo "\n\n✅ Available Models:\n";
        foreach ($result['models'] as $model) {
            echo "- " . $model['name'] . "\n";
        }
    }
}

curl_close($ch);

echo "</pre>";
?>
