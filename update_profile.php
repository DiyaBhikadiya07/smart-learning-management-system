<?php

include("config/db.php");

$user_id = $_SESSION['user_id'];

$full_name = trim($_POST['full_name']);

$mobile = trim($_POST['mobile']);

// Validation

if(strlen($full_name) < 3){

    die("Invalid name");
}

if(!preg_match("/^[0-9]{10}$/", $mobile)){

    die("Invalid mobile number");
}

// Current User

$user_query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($user_query);

$image_name = $user['profile_image'];

// Upload New Image

if(!empty($_FILES['profile_image']['name'])){

    $file_name =
        $_FILES['profile_image']['name'];

    $tmp_name =
        $_FILES['profile_image']['tmp_name'];

    $extension = strtolower(
        pathinfo($file_name, PATHINFO_EXTENSION)
    );

    $allowed = ['jpg','jpeg','png','webp'];

    if(!in_array($extension, $allowed)){

        die("Invalid image format");
    }

    $new_image =
        time() . "_" . rand(1000,9999)
        . "." . $extension;

    move_uploaded_file(
        $tmp_name,
        "uploads/profiles/" . $new_image
    );

    $image_name = $new_image;
}

// Update Query

$update_query = "
    UPDATE users

    SET
        full_name='$full_name',
        mobile='$mobile',
        profile_image='$image_name'

    WHERE id='$user_id'
";

if(mysqli_query($conn, $update_query)){

    $_SESSION['full_name'] = $full_name;

    echo "
    <script>
        alert('Profile Updated!');
        window.location.href='profile.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Something went wrong!');
        window.history.back();
    </script>
    ";
}
?>