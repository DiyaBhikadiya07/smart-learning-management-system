<?php

include("../config/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $teacher_id = $_SESSION['user_id'];

    $course_id = $_POST['course_id'];

    $material_title = trim($_POST['material_title']);

    $material_type = trim($_POST['material_type']);

    $file_name = $_FILES['material_file']['name'];

    $tmp_name = $_FILES['material_file']['tmp_name'];

    $file_size = $_FILES['material_file']['size'];

    // Validation

    if(strlen($material_title) < 3){

        echo "
        <script>
            alert('Title too short!');
            window.history.back();
        </script>
        ";

        exit();
    }

    // Extension

    $extension = strtolower(
        pathinfo($file_name, PATHINFO_EXTENSION)
    );

    // PDF

    if($material_type == 'pdf'){

        $allowed = ['pdf'];

        $upload_folder = "../uploads/materials/";

    }

    // VIDEO

    else{

        $allowed = ['mp4','mov','avi'];

        $upload_folder = "../uploads/videos/";
    }

    // Check Extension

    if(!in_array($extension, $allowed)){

        echo "
        <script>
            alert('Invalid file type!');
            window.history.back();
        </script>
        ";

        exit();
    }

    $mime =
    mime_content_type($tmp_name);

    if($material_type == 'pdf'
       &&
       $mime != 'application/pdf'){

        die("Invalid PDF file");
    }

    // Size Validation

    if($file_size > 50000000){

        echo "
        <script>
            alert('File too large!');
            window.history.back();
        </script>
        ";

        exit();
    }

    // Unique Name

    $new_file_name =
        time() . "_" . rand(1000,9999)
        . "." . $extension;

    // Upload Path

    $upload_path =
        $upload_folder . $new_file_name;

    move_uploaded_file(
        $tmp_name,
        $upload_path
    );

    // Insert Database

    $insert_query = "
        INSERT INTO materials
        (
            course_id,
            teacher_id,
            material_title,
            material_type,
            material_file
        )

        VALUES
        (
            '$course_id',
            '$teacher_id',
            '$material_title',
            '$material_type',
            '$new_file_name'
        )
    ";

    if(mysqli_query($conn, $insert_query)){

        $students_query = mysqli_query(
            $conn,
            "SELECT * FROM enrollments
             WHERE course_id='$course_id'"
        );

        while($student = mysqli_fetch_assoc($students_query)){

            $student_id = $student['student_id'];

            $message =
            "New study material uploaded in your course!";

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
        }

        echo "
        <script>
            alert('Material Uploaded Successfully!');
            window.location.href='dashboard.php';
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

}
?>