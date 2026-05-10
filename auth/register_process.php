<?php

include("../config/db.php");

include("../includes/send_mail.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = trim($_POST['role']);

    // =========================
    // FULL NAME VALIDATION
    // =========================

    if (strlen($full_name) < 3) {

        echo "
        <script>
            alert('Full name must be at least 3 characters!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // =========================
    // EMAIL VALIDATION
    // =========================

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "
        <script>
            alert('Invalid email format!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // Optional Gmail Restriction

    if (!preg_match("/@gmail\.com$/", $email)) {

        echo "
        <script>
            alert('Only Gmail addresses are allowed!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // =========================
    // MOBILE VALIDATION
    // =========================

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {

        echo "
        <script>
            alert('Mobile number must contain exactly 10 digits!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // =========================
    // PASSWORD VALIDATION
    // =========================

    if (strlen($password) < 8) {

        echo "
        <script>
            alert('Password must be at least 8 characters long!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // Minimum 3 numbers

    preg_match_all('/[0-9]/', $password, $numbers);

    if (count($numbers[0]) < 3) {

        echo "
        <script>
            alert('Password must contain at least 3 numbers!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // Special Character Check

    if (!preg_match('/[\W]/', $password)) {

        echo "
        <script>
            alert('Password must contain at least 1 special character!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // Password Match

    if ($password != $confirm_password) {

        echo "
        <script>
            alert('Passwords do not match!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // =========================
    // CHECK EXISTING EMAIL
    // =========================

    $check_email = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if (mysqli_num_rows($check_email) > 0) {

        echo "
        <script>
            alert('Email already exists!');
            window.location.href='../register.php';
        </script>
        ";

        exit();
    }

    // =========================
    // PASSWORD HASHING
    // =========================

    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $verification_token =
        bin2hex(random_bytes(32));

    // =========================
    // INSERT USER
    // =========================

    $insert_query = "

    INSERT INTO users
    (
        full_name,
        email,
        mobile,
        password,
        role,
        verification_token
    )

    VALUES
    (
        '$full_name',
        '$email',
        '$mobile',
        '$hashed_password',
        '$role',
        '$verification_token'
    )
    ";

    if (mysqli_query($conn, $insert_query)) {

        // Verification Link

        $verification_link =
        "http://localhost/study_portal/verify_email.php?token="
        . $verification_token;

        // Email Body

        $body = "

        <h2>Email Verification</h2>

        <p>
        Click below to verify your email:
        </p>

        <a href='$verification_link'>

            Verify Email

        </a>

        ";

        // Send Mail

        sendMail(
            $email,
            "Verify Your Email",
            $body
        );

        echo "
        <script>
            alert('Registration successful! Verify your email.');
            window.location.href='../login.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.location.href='../register.php';
        </script>
        ";
    }

}
?>
