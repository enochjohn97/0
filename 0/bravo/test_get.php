<?php
require 'config.php';

function mailcow_api_call($endpoint, $method = 'GET', $data = null) {
    $ch = curl_init();
    $url = rtrim(MAILCOW_API_URL, '/') . '/' . ltrim($endpoint, '/');
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $headers = ["X-API-Key: " . MAILCOW_API_KEY, "Content-Type: application/json"];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    return ['code' => $httpCode, 'response' => $response, 'error' => $error];
}

$res = mailcow_api_call('/api/v1/get/mailbox/all', 'GET');
echo "Code: " . $res['code'] . "\n";
echo "Response: " . substr($res['response'], 0, 1000) . "...\n";
?>
