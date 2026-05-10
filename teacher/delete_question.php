<?php

include("../config/db.php");

$id = $_GET['id'];

$quiz_id = $_GET['quiz_id'];

$delete_query = mysqli_query(
    $conn,
    "DELETE FROM questions
     WHERE id='$id'"
);

// Update Question Count

mysqli_query(
    $conn,
    "UPDATE quizzes
     SET total_questions = total_questions - 1
     WHERE id='$quiz_id'"
);

echo "
<script>
    alert('Question Deleted Successfully!');
    window.location.href='view_questions.php?quiz_id=$quiz_id';
</script>
";
?>