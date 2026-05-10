<?php

// =========================
// SANITIZE INPUT
// =========================

function sanitize($data){

    return htmlspecialchars(
        trim($data),
        ENT_QUOTES,
        'UTF-8'
    );
}

// =========================
// CSRF TOKEN
// =========================

function generateCSRFToken(){

    if(empty($_SESSION['csrf_token'])){

        $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// =========================
// VERIFY CSRF
// =========================

function verifyCSRFToken($token){

    return isset($_SESSION['csrf_token'])
    &&
    hash_equals(
        $_SESSION['csrf_token'],
        $token
    );
}

// =========================
// ROLE CHECK
// =========================

function checkRole($role){

    if(!isset($_SESSION['role'])
       ||
       $_SESSION['role'] != $role){

        header("Location: ../login.php");

        exit();
    }
}

// =========================
// SECURE FILE NAME
// =========================

function secureFileName($file_name){

    return preg_replace(
        "/[^a-zA-Z0-9\._-]/",
        "",
        $file_name
    );
}
?>