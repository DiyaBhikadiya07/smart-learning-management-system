<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];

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
            window.history.back();
        </script>
        ";

        exit();
    }

    // Update Query

    $update_query = "
        UPDATE questions

        SET
            question='$question',
            option1='$option1',
            option2='$option2',
            option3='$option3',
            option4='$option4',
            correct_answer='$correct_answer'

        WHERE id='$id'
    ";

    if (mysqli_query($conn, $update_query)) {

        echo "
        <script>
            alert('Question Updated Successfully!');
            window.location.href='teacher_quizzes.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.history.back();
        </script>
        ";
    }

}
?>