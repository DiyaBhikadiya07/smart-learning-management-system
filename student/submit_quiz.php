<?php

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_SESSION['user_id'];

    $quiz_id = $_POST['quiz_id'];

    $answers = $_POST['answer'];

    // Total Questions

    $total_questions_query = mysqli_query(
        $conn,
        "SELECT * FROM questions
         WHERE quiz_id='$quiz_id'"
    );

    $total_questions = mysqli_num_rows(
        $total_questions_query
    );

    $score = 0;

    // Check Answers

    while($question = mysqli_fetch_assoc($total_questions_query)){

        $question_id = $question['id'];

        $correct_answer = $question['correct_answer'];

        if(
            isset($answers[$question_id]) &&
            $answers[$question_id] == $correct_answer
        ){

            $score++;
        }
    }

    // Percentage

    $percentage =
        ($score / $total_questions) * 100;

    // Pass/Fail

    $status = ($percentage >= 40)
        ? "Pass"
        : "Fail";

    // Insert Result

    $insert_query = "
        INSERT INTO results
        (
            student_id,
            quiz_id,
            score,
            total_questions,
            percentage,
            status
        )

        VALUES
        (
            '$student_id',
            '$quiz_id',
            '$score',
            '$total_questions',
            '$percentage',
            '$status'
        )
    ";

    if (mysqli_query($conn, $insert_query)) {

        $message =
        "You completed a quiz with score: "
        . $score . "/" . $total_questions;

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
            alert('Quiz Submitted Successfully!');
            window.location.href='results.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Something went wrong!');
            window.location.href='quizzes.php';
        </script>
        ";
    }

}
?>