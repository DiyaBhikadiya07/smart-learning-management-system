<?php
include("includes/dashboard_header.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM notifications

     WHERE user_id='$user_id'

     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <h2 class="mb-4">
            Notifications
        </h2>

        <?php
        while($notification = mysqli_fetch_assoc($query)){
        ?>

        <div class="alert alert-primary">

            <?php echo $notification['message']; ?>

            <br>

            <small>

                <?php
                echo date(
                    "d M Y h:i A",
                    strtotime(
                        $notification['created_at']
                    )
                );
                ?>

            </small>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("includes/dashboard_footer.php");
?>