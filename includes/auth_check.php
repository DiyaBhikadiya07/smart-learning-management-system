<?php

if(session_status() === PHP_SESSION_NONE){

    session_start();
}

// Login Check

if(!isset($_SESSION['user_id'])){

    header("Location: ../login.php");

    exit();
}

// Session Timeout

$timeout_duration = 1800;

// 30 minutes

if(isset($_SESSION['LAST_ACTIVITY'])){

    if(
        (time() - $_SESSION['LAST_ACTIVITY'])
        > $timeout_duration
    ){

        session_unset();

        session_destroy();

        header("Location: ../login.php");

        exit();
    }
}

$_SESSION['LAST_ACTIVITY'] = time();
?>