<?php

include("config/db.php");

$user_id = $_SESSION['user_id'];

$new_password =
    trim($_POST['new_password']);

$confirm_password =
    trim($_POST['confirm_password']);

// Password Match

if($new_password != $confirm_password){

    die("Passwords do not match");
}

// Length

if(strlen($new_password) < 8){

    die("Password too short");
}

// Special Character

if(!preg_match('/[\W]/', $new_password)){

    die("Password must contain special character");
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

     SET password='$hashed_password'

     WHERE id='$user_id'"
);

echo "
<script>
    alert('Password Changed Successfully!');
    window.location.href='profile.php';
</script>
";
?>