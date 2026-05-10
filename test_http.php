<?php
$url = 'http://natnat.test/siswa';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $header_size);
$body = substr($response, $header_size);
curl_close($ch);

echo "HTTP STATUS: $httpcode\n";
echo "HEADERS:\n$header\n";
echo "BODY LENGTH: " . strlen($body) . "\n";
echo "BODY (HEX): " . bin2hex($body) . "\n";
echo "BODY (TEXT): $body\n";
