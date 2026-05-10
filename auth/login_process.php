<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users
         WHERE email=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user =
            mysqli_fetch_assoc($result);

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {

            if($user['email_verified'] == 0){

                echo "
                <script>
                    alert('Please verify your email first!');
                    window.location.href='../login.php';
                </script>
                ";

                exit();
            }

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['full_name'] = $user['full_name'];

            $_SESSION['role'] = $user['role'];

            // Redirect Based On Role

            if ($user['role'] == 'admin') {

                header("Location: ../admin/dashboard.php");

            } elseif ($user['role'] == 'teacher') {

                header("Location: ../teacher/dashboard.php");

            } else {

                header("Location: ../student/dashboard.php");
            }

        } else {

            echo "
            <script>
                alert('Invalid Password!');
                window.location.href='../login.php';
            </script>
            ";
        }

    } else {

        echo "
        <script>
            alert('Email Not Found!');
            window.location.href='../login.php';
        </script>
        ";
    }

}
?>
