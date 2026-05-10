<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$teacher_id = $_SESSION['user_id'];

$total_courses_query = mysqli_query(
    $conn,
    "SELECT * FROM courses
     WHERE teacher_id='$teacher_id'"
);

$total_courses = mysqli_num_rows(
    $total_courses_query
);
?>

<div class="container-fluid">

    <div class="row g-4">

        <!-- Total Courses -->

        <div class="col-lg-4">

            <div class="dashboard-card">

                <div class="card-icon bg-blue">

                    <i class="fa-solid fa-book"></i>

                </div>

                <h3>
                    <?php echo $total_courses; ?>
                </h3>

                <p>Total Courses</p>

            </div>

        </div>

        <!-- Add Course -->

        <div class="col-lg-4">

            <div class="dashboard-card">

                <div class="card-icon bg-green">

                    <i class="fa-solid fa-plus"></i>

                </div>

                <h3>Add</h3>

                <p>Create New Course</p>

                <a href="add_course.php"
                   class="btn btn-primary mt-3">

                    Add Course

                </a>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>
