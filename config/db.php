<?php

// Start Secure Session ONLY if not started

if (session_status() === PHP_SESSION_NONE) {

    // Session Security

    ini_set('session.cookie_httponly', 1);

    ini_set('session.use_only_cookies', 1);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    session_start();
}

// Database Connection

$host = "localhost";

$username = "root";

$password = "";

$database = "study_portal";

// Connection

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Check Connection

if(!$conn){

    die("Database Connection Failed!");
}
?>

?>
