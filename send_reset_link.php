<?php

include("config/db.php");

include("includes/send_mail.php");

$email = trim($_POST['email']);

// Check User

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE email='$email'"
);

if(mysqli_num_rows($query) == 0){

    die("Email not found");
}

// Token

$reset_token =
    bin2hex(random_bytes(32));

// Save Token

mysqli_query(
    $conn,
    "UPDATE users

     SET reset_token='$reset_token'

     WHERE email='$email'"
);

// Reset Link

$reset_link =
"http://localhost/study_portal/reset_password.php?token="
. $reset_token;

// Email Body

$body = "

<h2>Password Reset</h2>

<p>
Click below to reset password:
</p>

<a href='$reset_link'>

Reset Password

</a>

";

// Send Mail

sendMail(
    $email,
    "Reset Password",
    $body
);

echo "
<script>
    alert('Reset link sent to your email!');
    window.location.href='login.php';
</script>
";
?>