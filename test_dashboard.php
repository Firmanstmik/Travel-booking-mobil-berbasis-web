<?php
// Test dashboard access
echo "Testing dashboard access...\n";

$url = 'http://localhost:8000/admin/dashboard';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";

if ($httpCode == 200) {
    echo "✅ Dashboard accessible\n";
} elseif ($httpCode == 302) {
    echo "⚠️ Dashboard redirecting (probably to login)\n";
} elseif ($httpCode == 500) {
    echo "❌ Dashboard has server error\n";
} else {
    echo "❌ Dashboard not accessible (HTTP $httpCode)\n";
}
