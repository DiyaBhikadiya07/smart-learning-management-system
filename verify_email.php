<?php

include("config/db.php");

$token = $_GET['token'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users

     WHERE verification_token='$token'"
);

if(mysqli_num_rows($query) == 0){

    die("Invalid token");
}

// Verify

mysqli_query(
    $conn,
    "UPDATE users

     SET
        email_verified=1,
        verification_token=NULL

     WHERE verification_token='$token'"
);

echo "
<script>
    alert('Email Verified Successfully!');
    window.location.href='login.php';
</script>
";
?>