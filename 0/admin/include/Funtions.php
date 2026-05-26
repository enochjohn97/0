<?php
// Start output buffering
ob_start();

// Start session at the very beginning to avoid header issues
// require_once("sessions.php");

function Redirect_to($New_Location) {
    header("Location:" . $New_Location);
    exit;
}

function getDatabaseConnection() {
    $connection = mysqli_connect('localhost', 'root', 'refine', 'refined_db');
    if (!$connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    return $connection;
}

function login($Username, $Password) {
    $connection = getDatabaseConnection();

    // Use prepared statements for security
    $stmt = $connection->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->bind_param("ss", $Username, $Password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {
        $stmt->close();
        $connection->close();
        return $admin;
    } else {
        $stmt->close();
        $connection->close();
        return null;
    }
}

function status() {
    return isset($_SESSION["User_Id"]);
}

function confirm_login() {
    if (!status()) {
        $_SESSION["ErrorMessage"] = "Login Required!";
        Redirect_to("login.php");
    }
}

// Flush output buffer
ob_end_flush();
?>
