<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$users_query = mysqli_query(
    $conn,
    "SELECT * FROM users
     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <h2 class="mb-4">
            Manage Users
        </h2>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Mobile</th>

                        <th>Role</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    while($user = mysqli_fetch_assoc($users_query)){
                    ?>

                    <tr>

                        <td>

                            <?php echo $user['id']; ?>

                        </td>

                        <td>

                            <?php echo $user['full_name']; ?>

                        </td>

                        <td>

                            <?php echo $user['email']; ?>

                        </td>

                        <td>

                            <?php echo $user['mobile']; ?>

                        </td>

                        <td>

                            <span class="badge bg-primary">

                                <?php echo ucfirst($user['role']); ?>

                            </span>

                        </td>

                        <td>

                            <?php
                            if($user['role'] != 'admin'){
                            ?>

                            <a href="delete_user.php?id=<?php echo $user['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this user?')">

                                Delete

                            </a>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>