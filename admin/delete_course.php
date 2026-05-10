<?php

include("../config/db.php");

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM courses
     WHERE id='$id'"
);

echo "
<script>
    alert('Course Deleted Successfully!');
    window.location.href='manage_courses.php';
</script>
";
?>