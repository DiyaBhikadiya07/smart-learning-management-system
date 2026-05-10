<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $quiz_id = $_POST['quiz_id'];

    $question = trim($_POST['question']);

    $option1 = trim($_POST['option1']);

    $option2 = trim($_POST['option2']);

    $option3 = trim($_POST['option3']);

    $option4 = trim($_POST['option4']);

    $correct_answer = trim($_POST['correct_answer']);

    // Validation

    if (strlen($question) < 10) {

        echo "
        <script>
            alert('Question too short!');
            window.location.href='teacher_quizzes.php';
        </script>
        ";

        exit();
    }

    // Insert Question

    $insert_query = "
        INSERT INTO questions
        (
            quiz_id,
            question,
            option1,
            option2,
            option3,
            option4,
            correct_answer
        )

        VALUES
        (
            '$quiz_id',
            '$question',
            '$option1',
            '$option2',
            '$option3',
            '$option4',
            '$correct_answer'
        )
    ";

    if (mysqli_query($conn, $insert_query)) {

        // Update total questions

        mysqli_query(
            $conn,
            "UPDATE quizzes
             SET total_questions = total_questions + 1
             WHERE id='$quiz_id'"
        );

        echo "
        <script>
            alert('Question Added!');
            window.location.href='teacher_quizzes.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.location.href='teacher_quizzes.php';
        </script>
        ";
    }

}
?>