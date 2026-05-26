<?php
// actions.php
session_start();
require_once 'config.php';
set_time_limit(0); // Prevent timeout for large CSV uploads

// Ensure user is logged in for any action
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('HTTP/1.1 403 Forbidden');
    exit('Unauthorized');
}

// Helper function to make Mailcow API calls
function mailcow_api_call($endpoint, $method = 'GET', $data = null) {
    $ch = curl_init();
    $url = rtrim(MAILCOW_API_URL, '/') . '/' . ltrim($endpoint, '/');
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $headers = [
        "X-API-Key: " . MAILCOW_API_KEY,
        "Content-Type: application/json"
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15); // Set timeout to 15 seconds per request
    
    // For development, bypass SSL checks if you don't have a valid cert
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'response' => $response,
        'error' => $error
    ];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'add_single') {
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $quota = (int)($_POST['quota'] ?? DEFAULT_QUOTA);
    
    $local_part = strtolower(trim($username));
    $name = trim($firstname . ' ' . $lastname);
    $domain = TARGET_DOMAIN;
    
    $data = [
        "local_part" => $local_part,
        "domain" => $domain,
        "name" => $name,
        "password" => $password,
        "password2" => $password,
        "quota" => $quota,
        "active" => 1
    ];
    
    $result = mailcow_api_call('/api/v1/add/mailbox', 'POST', $data);
    $decoded = json_decode($result['response'], true);
    
    $is_error = false;
    $error_msg = 'Unknown API error';
    if ($result['code'] >= 400) {
        $is_error = true;
    } elseif (is_array($decoded) && isset($decoded[0]['type']) && ($decoded[0]['type'] === 'danger' || $decoded[0]['type'] === 'error')) {
        $is_error = true;
        $error_msg = $decoded[0]['msg'] ?? $error_msg;
        if (is_array($error_msg)) $error_msg = implode(', ', $error_msg);
    } elseif (is_array($decoded) && isset($decoded['type']) && ($decoded['type'] === 'danger' || $decoded['type'] === 'error')) {
        $is_error = true;
        $error_msg = $decoded['msg'] ?? $error_msg;
        if (is_array($error_msg)) $error_msg = implode(', ', $error_msg);
    }
    
    if (!$is_error && $result['code'] >= 200 && $result['code'] < 300) {
        $_SESSION['success_msg'] = "Mailbox $local_part@$domain added successfully.";
    } else {
        $_SESSION['error_msg'] = "Error adding mailbox: " . htmlspecialchars($error_msg);
    }
    header("Location: dashboard.php");
    exit;
}

if ($action === 'delete') {
    $email = $_POST['email'] ?? '';
    if ($email) {
        $data = ["items" => [$email]];
        $result = mailcow_api_call('/api/v1/delete/mailbox', 'POST', $data);
        
        if ($result['code'] >= 200 && $result['code'] < 300) {
            $_SESSION['success_msg'] = "Mailbox $email deleted successfully.";
        } else {
            $_SESSION['error_msg'] = "Error deleting mailbox.";
        }
    }
    header("Location: dashboard.php");
    exit;
}

if ($action === 'bulk_add') {
    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        
        if ($handle !== FALSE) {
            $headers = fgetcsv($handle, 1000, ","); // Skip headers
            $added = 0;
            $errors = 0;
            
            // Expected CSV format: firstname,lastname,username,password,orgUnit,department,phone,recouveryEmail
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Skip completely empty rows
                if (empty(array_filter($data))) continue;
                
                $firstname = $data[0] ?? '';
                $lastname = $data[1] ?? '';
                $username = $data[2] ?? '';
                $password = $data[3] ?? '';
                
                // Mailcow does not natively support orgUnit, department, phone, recoveryEmail in the standard add mailbox endpoint. 
                // They can be added to attributes if necessary, but we'll stick to standard fields for account creation.
                
                if (empty($username) || empty($password)) {
                    $errors++;
                    continue;
                }
                
                $local_part = strtolower(trim($username));
                $name = trim($firstname . ' ' . $lastname);
                
                $payload = [
                    "local_part" => $local_part,
                    "domain" => TARGET_DOMAIN,
                    "name" => $name,
                    "password" => $password,
                    "password2" => $password,
                    "quota" => DEFAULT_QUOTA,
                    "active" => 1
                ];
                
                $res = mailcow_api_call('/api/v1/add/mailbox', 'POST', $payload);
                if ($res['code'] >= 200 && $res['code'] < 300) {
                    $added++;
                } else {
                    $errors++;
                }
            }
            fclose($handle);
            
            if ($errors > 0) {
                $_SESSION['error_msg'] = "Bulk upload completed: $added added, $errors failed.";
            } else {
                $_SESSION['success_msg'] = "Bulk upload completed successfully. $added users added.";
            }
        } else {
            $_SESSION['error_msg'] = "Error reading CSV file.";
        }
    } else {
         $_SESSION['error_msg'] = "No valid file uploaded.";
    }
    header("Location: dashboard.php");
    exit;
} // Close bulk_add block

if ($action === 'add_single_ajax') {
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['ok' => false, 'msg' => 'Missing username or password']);
        exit;
    }
    
    $local_part = strtolower(trim($username));
    $name = trim($firstname . ' ' . $lastname);
    
    $payload = [
        "local_part" => $local_part,
        "domain" => TARGET_DOMAIN,
        "name" => $name,
        "password" => $password,
        "password2" => $password,
        "quota" => DEFAULT_QUOTA,
        "active" => 1
    ];
    
    $res = mailcow_api_call('/api/v1/add/mailbox', 'POST', $payload);
    $decoded = json_decode($res['response'], true);
    
    $is_error = false;
    $errorMsg = 'API error';
    if ($res['code'] >= 400) {
        $is_error = true;
    } elseif (is_array($decoded) && isset($decoded[0]['type']) && ($decoded[0]['type'] === 'danger' || $decoded[0]['type'] === 'error')) {
        $is_error = true;
    } elseif (is_array($decoded) && isset($decoded['type']) && ($decoded['type'] === 'danger' || $decoded['type'] === 'error')) {
        $is_error = true;
    }
    
    if (!$is_error && $res['code'] >= 200 && $res['code'] < 300) {
        echo json_encode(['ok' => true]);
    } else {
        if (is_array($decoded) && isset($decoded[0]['message'])) {
            $errorMsg = $decoded[0]['message'];
        } elseif (is_array($decoded) && isset($decoded[0]['msg'])) {
            $errorMsg = implode(', ', (array)$decoded[0]['msg']);
        } elseif (is_array($decoded) && isset($decoded['msg'])) {
            $errorMsg = $decoded['msg'];
        } else {
            $errorMsg = 'API Error (Code: ' . $res['code'] . ')';
        }
        echo json_encode([
            'ok' => false, 
            'msg' => $errorMsg,
            'debug_url' => rtrim(MAILCOW_API_URL, '/') . '/api/v1/add/mailbox',
            'debug_code' => $res['code'],
            'debug_curl_error' => $res['error'],
            'debug_raw' => substr($res['response'], 0, 500)
        ]);
    }
    exit;
}

if ($action === 'bulk_add_complete') {
    $added = (int)($_GET['added'] ?? 0);
    $errors = (int)($_GET['errors'] ?? 0);
    
    if ($errors > 0) {
        $_SESSION['error_msg'] = "Bulk upload completed: $added added, $errors failed.";
    } else {
        $_SESSION['success_msg'] = "Bulk upload completed successfully. $added users added.";
    }
    header("Location: dashboard.php");
    exit;
}

// Function used by dashboard to fetch mailboxes
function get_mailboxes() {
    $result = mailcow_api_call('/api/v1/get/mailbox/all', 'GET');
    if ($result['code'] === 200) {
        return json_decode($result['response'], true);
    }
    
    // Debug info for the user
    echo "<div style='background:#fee2e2; color:#b91c1c; padding:10px; margin:10px; border-radius:5px;'>";
    echo "<strong>API Error getting mailboxes:</strong><br>";
    echo "HTTP Code: " . $result['code'] . "<br>";
    echo "cURL Error: " . $result['error'] . "<br>";
    echo "Raw Response: " . htmlspecialchars(substr($result['response'], 0, 200));
    echo "</div>";
    
    return [];
}
?>
