<?php

include("config/db.php");

$token =
    trim($_POST['token']);

$new_password =
    trim($_POST['new_password']);

$confirm_password =
    trim($_POST['confirm_password']);

// Match

if($new_password != $confirm_password){

    die("Passwords do not match");
}

// Validate

if(strlen($new_password) < 8){

    die("Password too short");
}

// Check Token

$query = mysqli_query(
    $conn,
    "SELECT * FROM users

     WHERE reset_token='$token'"
);

if(mysqli_num_rows($query) == 0){

    die("Invalid token");
}

// Hash

$hashed_password =
    password_hash(
        $new_password,
        PASSWORD_DEFAULT
    );

// Update Password

mysqli_query(
    $conn,
    "UPDATE users

     SET
        password='$hashed_password',
        reset_token=NULL

     WHERE reset_token='$token'"
);

echo "
<script>
    alert('Password Reset Successful!');
    window.location.href='login.php';
</script>
";
?>