<?php
require 'config.php';
function test_api($endpoint, $method='GET', $data=null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://mail.coeg.edu.ng' . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    if($method=='POST'){
        curl_setopt($ch, CURLOPT_POST, true);
        if($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-API-Key: ' . MAILCOW_API_KEY, 'Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $resp = curl_exec($ch);
    echo $endpoint . " => Code: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . "\nResp: " . $resp . "\n\n";
    curl_close($ch);
}
test_api('/api/v1/get/mailbox/all');
test_api('/api/v1/add/mailbox', 'POST', ['local_part'=>'test', 'domain'=>TARGET_DOMAIN, 'name'=>'Test', 'password'=>'Test1234!', 'active'=>1]);
