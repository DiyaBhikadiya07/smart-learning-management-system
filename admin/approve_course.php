<?php

include("../config/db.php");

$id = $_GET['id'];

mysqli_query(
    $conn,
    "UPDATE courses

     SET status='approved'

     WHERE id='$id'"
);

echo "
<script>
    alert('Course Approved!');
    window.location.href='manage_courses.php';
</script>
";
?>