<?php

include("../config/db.php");

$student_id = $_SESSION['user_id'];

$course_id = $_GET['course_id'];

// Check Already Enrolled

$check_query = mysqli_query(
    $conn,
    "SELECT * FROM enrollments

     WHERE student_id='$student_id'

     AND course_id='$course_id'"
);

if(mysqli_num_rows($check_query) > 0){

    echo "
    <script>
        alert('Already Enrolled!');
        window.location.href='courses.php';
    </script>
    ";

    exit();
}

// Insert Enrollment

$insert_query = "
    INSERT INTO enrollments
    (
        student_id,
        course_id
    )

    VALUES
    (
        '$student_id',
        '$course_id'
    )
";

if(mysqli_query($conn, $insert_query)){

    $message =
    "You enrolled in a new course successfully!";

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
        alert('Course Enrolled Successfully!');
        window.location.href='my_courses.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Something went wrong!');
        window.location.href='courses.php';
    </script>
    ";
}
?>