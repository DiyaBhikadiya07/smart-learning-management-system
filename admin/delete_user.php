<?php

include("../config/db.php");

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM users
     WHERE id='$id'"
);

echo "
<script>
    alert('User Deleted Successfully!');
    window.location.href='manage_users.php';
</script>
";
?>