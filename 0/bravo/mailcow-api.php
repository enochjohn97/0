<?php
session_start();
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    echo json_encode(['ok' => false, 'msg' => 'Unauthorized Access']);
    exit;
}

header('Content-Type: application/json');

$MAILCOW_URL = "https://mail.coeg.edu.ng";
$API_KEY = "02BDFF-CB2C47-7A517A-59613F-0C6AC4";
$DOMAIN = "coeg.edu.ng";

// Read incoming JSON body
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['ok' => false, 'msg' => 'Invalid request']);
    exit;
}

function make_mailcow_request($method, $endpoint, $payload = null) {
    global $MAILCOW_URL, $API_KEY;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $MAILCOW_URL . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    $headers = [
        "X-API-Key: " . $API_KEY,
        "Accept: application/json"
    ];

    if ($payload !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $headers[] = "Content-Type: application/json";
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local/development environments
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $result = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['code' => $httpcode, 'response' => json_decode($result, true) ?? ['raw' => $result]];
}

if ($data['action'] === 'add_mailbox') {
    $email = $data['email'] ?? '';
    $name = $data['name'] ?? '';
    $password = $data['password'] ?? '';
    $quota = $data['quota'] ?? 1024;
    
    if (!$email || !$password) {
        echo json_encode(['ok' => false, 'msg' => 'Email and password are required']);
        exit;
    }

    $local_part = explode('@', $email)[0];

    $payload = [
        "local_part" => $local_part,
        "domain" => $DOMAIN,
        "name" => $name,
        "password" => $password,
        "password2" => $password,
        "quota" => $quota,
        "active" => "1",
        "force_pw_update" => "1",
        "tls_enforce_in" => "0",
        "tls_enforce_out" => "0"
    ];

    $res = make_mailcow_request('POST', '/api/v1/add/mailbox', $payload);
    
    if (isset($res['response']) && is_array($res['response'])) {
        foreach ($res['response'] as $item) {
            if (isset($item['type']) && $item['type'] === 'success') {
                echo json_encode(['ok' => true, 'msg' => $item['msg'] ?? 'Created']);
                exit;
            }
            if (isset($item['type']) && ($item['type'] === 'danger' || $item['type'] === 'error')) {
                echo json_encode(['ok' => false, 'msg' => $item['msg'] ?? 'Error']);
                exit;
            }
        }
    }
    
    echo json_encode(['ok' => false, 'msg' => 'Unexpected response', 'debug' => $res]);
    exit;

} elseif ($data['action'] === 'list_mailboxes') {
    $res = make_mailcow_request('GET', '/api/v1/get/mailbox/all');
    echo json_encode(['ok' => true, 'data' => $res['response']]);
    exit;

} elseif ($data['action'] === 'bulk_update_quota') {
    $quota = (int)($data['quota'] ?? 50);
    
    // Get all mailboxes
    $res = make_mailcow_request('GET', '/api/v1/get/mailbox/all');
    if (!isset($res['response']) || !is_array($res['response'])) {
        echo json_encode(['ok' => false, 'msg' => 'Failed to fetch mailboxes']);
        exit;
    }
    
    $items = [];
    foreach ($res['response'] as $mb) {
        // Only target our domain
        if ($mb['domain'] === $DOMAIN) {
            $items[] = $mb['username'];
        }
    }
    
    if (empty($items)) {
        echo json_encode(['ok' => false, 'msg' => 'No mailboxes found in domain']);
        exit;
    }
    
    $payload = [
        "items" => $items,
        "attr" => [
            "quota" => $quota
        ]
    ];
    
    $update_res = make_mailcow_request('POST', '/api/v1/edit/mailbox', $payload);
    echo json_encode(['ok' => true, 'msg' => 'Successfully updated ' . count($items) . ' mailboxes to ' . $quota . ' MB']);
    exit;

} else {
    echo json_encode(['ok' => false, 'msg' => 'Unknown action']);
    exit;
}
