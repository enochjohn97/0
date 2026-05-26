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
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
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

// First, check the password policy
echo "=== Checking password policy ===\n";
$res = mailcow_api_call('/api/v1/get/passwordpolicy', 'GET');
echo "Code: " . $res['code'] . "\n";
echo "Response: " . $res['response'] . "\n\n";

// Try different passwords
$passwords = [
    'short1' => 'Ab1!',
    'medium' => 'Abcdef1!',
    'long_complex' => 'MyStr0ng!P@ssw0rd2024',
    'very_long' => 'ThisIsAVeryLongAndComplexP@ssw0rd!2024#Secure',
];

foreach ($passwords as $label => $pw) {
    echo "=== Testing password: $label ($pw) ===\n";
    $payload = [
        "local_part" => "pwtest_" . $label,
        "domain" => TARGET_DOMAIN,
        "name" => "Password Test $label",
        "password" => $pw,
        "password2" => $pw,
        "quota" => DEFAULT_QUOTA,
        "active" => 1
    ];
    $res = mailcow_api_call('/api/v1/add/mailbox', 'POST', $payload);
    echo "Code: " . $res['code'] . "\n";
    echo "Response: " . $res['response'] . "\n\n";
}
?>
