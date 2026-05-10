<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = $_SESSION['user_id'];

    $quiz_title = trim($_POST['quiz_title']);

    $quiz_description = trim($_POST['quiz_description']);

    // Validation

    if (strlen($quiz_title) < 5) {

        echo "
        <script>
            alert('Quiz title too short!');
            window.location.href='add_quiz.php';
        </script>
        ";

        exit();
    }

    if (strlen($quiz_description) < 20) {

        echo "
        <script>
            alert('Description too short!');
            window.location.href='add_quiz.php';
        </script>
        ";

        exit();
    }

    // Insert Quiz

    $insert_query = "
        INSERT INTO quizzes
        (
            teacher_id,
            quiz_title,
            quiz_description
        )

        VALUES
        (
            '$teacher_id',
            '$quiz_title',
            '$quiz_description'
        )
    ";

    if (mysqli_query($conn, $insert_query)) {

        echo "
        <script>
            alert('Quiz Created Successfully!');
            window.location.href='teacher_quizzes.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.location.href='add_quiz.php';
        </script>
        ";
    }

}
?>