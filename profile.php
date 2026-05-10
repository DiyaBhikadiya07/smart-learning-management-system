<?php
include("includes/dashboard_header.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);
?>

<div class="container-fluid">

    <div class="row g-4">

        <!-- Profile Card -->

        <div class="col-lg-4">

            <div class="dashboard-card text-center">

                <?php

                $image =
                !empty($user['profile_image'])
                ? $user['profile_image']
                : "default.png";

                ?>

                <!-- Image -->

                <img src="uploads/profiles/<?php echo $image; ?>"
                     class="rounded-circle mb-4"
                     width="180"
                     height="180"
                     style="object-fit:cover;">

                <h3>

                    <?php echo htmlspecialchars($user['full_name']); ?>

                </h3>

                <p class="text-muted">

                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>

                </p>

                <p>

                    <?php echo htmlspecialchars($user['email']); ?>

                </p>

                <p>

                    <?php echo htmlspecialchars($user['mobile']); ?>

                </p>

            </div>

        </div>

        <!-- Edit Form -->

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Edit Profile
                </h2>

                <form action="update_profile.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <!-- Name -->

                    <div class="mb-3">

                        <label class="form-label">
                            Full Name
                        </label>

                        <input type="text"
                               name="full_name"
                               class="form-control"
                               value="<?php echo htmlspecialchars($user['full_name']); ?>"
                               required>

                    </div>

                    <!-- Mobile -->

                    <div class="mb-3">

                        <label class="form-label">
                            Mobile Number
                        </label>

                        <input type="text"
                               name="mobile"
                               class="form-control"
                               maxlength="10"
                               value="<?php echo $user['mobile']; ?>"
                               required>

                    </div>

                    <!-- Profile Image -->

                    <div class="mb-4">

                        <label class="form-label">
                            Profile Image
                        </label>

                        <input type="file"
                               name="profile_image"
                               class="form-control">

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Update Profile

                    </button>

                </form>

                <!-- Change Password -->

                <hr class="my-5">

                <h2 class="mb-4">
                    Change Password
                </h2>

                <form action="change_password.php"
                      method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            New Password
                        </label>

                        <input type="password"
                               name="new_password"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Confirm Password
                        </label>

                        <input type="password"
                               name="confirm_password"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-dark px-5">

                        Change Password

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("includes/dashboard_footer.php");
?>