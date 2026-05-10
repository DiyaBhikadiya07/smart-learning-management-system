<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = $_SESSION['user_id'];

    $course_title = trim($_POST['course_title']);

    $course_description = trim($_POST['course_description']);

    $course_duration = trim($_POST['course_duration']);

    $course_category = trim($_POST['course_category']);

    // =========================
    // VALIDATIONS
    // =========================

    if (strlen($course_title) < 5) {

        echo "
        <script>
            alert('Course title too short!');
            window.location.href='add_course.php';
        </script>
        ";

        exit();
    }

    if (strlen($course_description) < 30) {

        echo "
        <script>
            alert('Description must contain at least 30 characters!');
            window.location.href='add_course.php';
        </script>
        ";

        exit();
    }

    // =========================
    // IMAGE VALIDATION
    // =========================

    $image_name = $_FILES['course_thumbnail']['name'];

    $tmp_name = $_FILES['course_thumbnail']['tmp_name'];

    $image_size = $_FILES['course_thumbnail']['size'];

    $allowed_extensions = ['jpg','jpeg','png','webp'];

    $image_extension = strtolower(
        pathinfo($image_name, PATHINFO_EXTENSION)
    );

    if (!in_array($image_extension, $allowed_extensions)) {

        echo "
        <script>
            alert('Only JPG, PNG, WEBP allowed!');
            window.location.href='add_course.php';
        </script>
        ";

        exit();
    }

    if ($image_size > 2000000) {

        echo "
        <script>
            alert('Image size must be less than 2MB!');
            window.location.href='add_course.php';
        </script>
        ";

        exit();
    }

    // Unique Image Name

    $new_image_name =
        time() . "_" . rand(1000,9999)
        . "." . $image_extension;

    // Upload Path

    $upload_path =
        "../uploads/course_thumbnails/"
        . $new_image_name;

    move_uploaded_file(
        $tmp_name,
        $upload_path
    );

    // =========================
    // INSERT COURSE
    // =========================

    $insert_query = "
        INSERT INTO courses
        (
            teacher_id,
            course_title,
            course_description,
            course_duration,
            course_category,
            course_thumbnail
        )

        VALUES
        (
            '$teacher_id',
            '$course_title',
            '$course_description',
            '$course_duration',
            '$course_category',
            '$new_image_name'
        )
    ";

    if (mysqli_query($conn, $insert_query)) {

        echo "
        <script>
            alert('Course Added Successfully!');
            window.location.href='dashboard.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.location.href='add_course.php';
        </script>
        ";
    }

}
?>  