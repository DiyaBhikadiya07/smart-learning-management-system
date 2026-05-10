<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$teacher_id = $_SESSION['user_id'];

// Total Quizzes

$total_quizzes_query = mysqli_query(
    $conn,
    "SELECT * FROM quizzes
     WHERE teacher_id='$teacher_id'"
);

$total_quizzes =
    mysqli_num_rows($total_quizzes_query);

// Total Questions

$total_questions_query = mysqli_query(
    $conn,
    "SELECT questions.*

     FROM questions

     INNER JOIN quizzes
     ON questions.quiz_id = quizzes.id

     WHERE quizzes.teacher_id='$teacher_id'"
);

$total_questions =
    mysqli_num_rows($total_questions_query);

// Total Attempts

$total_attempts_query = mysqli_query(
    $conn,
    "SELECT results.*

     FROM results

     INNER JOIN quizzes
     ON results.quiz_id = quizzes.id

     WHERE quizzes.teacher_id='$teacher_id'"
);

$total_attempts =
    mysqli_num_rows($total_attempts_query);

// Average Performance

$average_query = mysqli_query(
    $conn,
    "SELECT AVG(results.percentage)
     AS average_percentage

     FROM results

     INNER JOIN quizzes
     ON results.quiz_id = quizzes.id

     WHERE quizzes.teacher_id='$teacher_id'"
);

$average_data =
    mysqli_fetch_assoc($average_query);

$average_percentage =
    round(
        $average_data['average_percentage'],
        2
    );
?>

<div class="container-fluid">

    <div class="row g-4">

        <!-- Total Quizzes -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-blue">

                    <i class="fa-solid fa-file-circle-question"></i>

                </div>

                <h3>

                    <?php echo $total_quizzes; ?>

                </h3>

                <p>Total Quizzes</p>

            </div>

        </div>

        <!-- Questions -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-green">

                    <i class="fa-solid fa-book"></i>

                </div>

                <h3>

                    <?php echo $total_questions; ?>

                </h3>

                <p>Total Questions</p>

            </div>

        </div>

        <!-- Attempts -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-orange">

                    <i class="fa-solid fa-users"></i>

                </div>

                <h3>

                    <?php echo $total_attempts; ?>

                </h3>

                <p>Quiz Attempts</p>

            </div>

        </div>

        <!-- Average -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-red">

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <h3>

                    <?php echo $average_percentage; ?>%

                </h3>

                <p>Average Performance</p>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>