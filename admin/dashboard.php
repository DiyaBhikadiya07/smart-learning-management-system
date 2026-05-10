<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

// Total Students

$students_query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE role='student'"
);

$total_students =
    mysqli_num_rows($students_query);

// Total Teachers

$teachers_query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE role='teacher'"
);

$total_teachers =
    mysqli_num_rows($teachers_query);

// Total Courses

$courses_query = mysqli_query(
    $conn,
    "SELECT * FROM courses"
);

$total_courses =
    mysqli_num_rows($courses_query);

// Total Quizzes

$quizzes_query = mysqli_query(
    $conn,
    "SELECT * FROM quizzes"
);

$total_quizzes =
    mysqli_num_rows($quizzes_query);
?>

<div class="container-fluid">

    <div class="row g-4">

        <!-- Students -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-blue">

                    <i class="fa-solid fa-user-graduate"></i>

                </div>

                <h3>

                    <?php echo $total_students; ?>

                </h3>

                <p>Total Students</p>

            </div>

        </div>

        <!-- Teachers -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-green">

                    <i class="fa-solid fa-chalkboard-user"></i>

                </div>

                <h3>

                    <?php echo $total_teachers; ?>

                </h3>

                <p>Total Teachers</p>

            </div>

        </div>

        <!-- Courses -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-orange">

                    <i class="fa-solid fa-book"></i>

                </div>

                <h3>

                    <?php echo $total_courses; ?>

                </h3>

                <p>Total Courses</p>

            </div>

        </div>

        <!-- Quizzes -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-red">

                    <i class="fa-solid fa-file-circle-question"></i>

                </div>

                <h3>

                    <?php echo $total_quizzes; ?>

                </h3>

                <p>Total Quizzes</p>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>
