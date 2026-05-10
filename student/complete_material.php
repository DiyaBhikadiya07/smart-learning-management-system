<?php

include("../config/db.php");

$student_id = $_SESSION['user_id'];

$course_id = $_GET['course_id'];

$material_id = $_GET['material_id'];

// Check Already Completed

$check_query = mysqli_query(
    $conn,
    "SELECT * FROM course_progress

     WHERE student_id='$student_id'

     AND material_id='$material_id'
    "
);

if(mysqli_num_rows($check_query) > 0){

    header(
        "Location: course_materials.php?course_id=$course_id"
    );

    exit();
}

// Insert Progress

mysqli_query(
    $conn,
    "INSERT INTO course_progress
    (
        student_id,
        course_id,
        material_id
    )

    VALUES
    (
        '$student_id',
        '$course_id',
        '$material_id'
    )"
);

// Notification

$message =
"Congratulations! You completed a study material.";

mysqli_query(
    $conn,
    "INSERT INTO notifications
    (
        user_id,
        message
    )

    VALUES
    (
        '$student_id',
        '$message'
    )"
);

echo "
<script>
    alert('Material marked as completed!');
    window.location.href='course_materials.php?course_id=$course_id';
</script>
";
?>