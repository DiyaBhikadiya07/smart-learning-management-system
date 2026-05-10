<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$student_id = $_SESSION['user_id'];

// Total Quizzes

$total_quizzes_query = mysqli_query(
    $conn,
    "SELECT * FROM results
     WHERE student_id='$student_id'"
);

$total_quizzes =
    mysqli_num_rows($total_quizzes_query);

// Average Percentage

$average_query = mysqli_query(
    $conn,
    "SELECT AVG(percentage)
     AS average_percentage

     FROM results

     WHERE student_id='$student_id'"
);

$average_data =
    mysqli_fetch_assoc($average_query);

$average_percentage =
    round(
        $average_data['average_percentage'],
        2
    );

// Pass Count

$pass_query = mysqli_query(
    $conn,
    "SELECT * FROM results

     WHERE student_id='$student_id'

     AND status='Pass'"
);

$total_pass =
    mysqli_num_rows($pass_query);

// Fail Count

$fail_query = mysqli_query(
    $conn,
    "SELECT * FROM results

     WHERE student_id='$student_id'

     AND status='Fail'"
);

$total_fail =
    mysqli_num_rows($fail_query);

// Chart Data

$chart_query = mysqli_query(
    $conn,
    "SELECT quizzes.quiz_title,
            results.percentage

     FROM results

     INNER JOIN quizzes
     ON results.quiz_id = quizzes.id

     WHERE results.student_id='$student_id'"
);

$quiz_titles = [];
$quiz_scores = [];

while($row = mysqli_fetch_assoc($chart_query)){

    $quiz_titles[] = $row['quiz_title'];

    $quiz_scores[] = $row['percentage'];
}
?>

<div class="container-fluid">

    <!-- Cards -->

    <div class="row g-4 mb-4">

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

        <!-- Average -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-green">

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <h3>

                    <?php echo $average_percentage; ?>%

                </h3>

                <p>Average Score</p>

            </div>

        </div>

        <!-- Pass -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-orange">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <h3>

                    <?php echo $total_pass; ?>

                </h3>

                <p>Passed</p>

            </div>

        </div>

        <!-- Fail -->

        <div class="col-lg-3">

            <div class="dashboard-card">

                <div class="card-icon bg-red">

                    <i class="fa-solid fa-circle-xmark"></i>

                </div>

                <h3>

                    <?php echo $total_fail; ?>

                </h3>

                <p>Failed</p>

            </div>

        </div>

    </div>

    <!-- Chart -->

    <div class="dashboard-card">

        <h2 class="mb-4">
            Quiz Performance Analytics
        </h2>

        <canvas id="performanceChart"></canvas>

    </div>

</div>

<!-- Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
    document.getElementById('performanceChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels:
            <?php echo json_encode($quiz_titles); ?>,

        datasets: [{

            label: 'Quiz Percentage',

            data:
                <?php echo json_encode($quiz_scores); ?>,

            borderWidth: 2

        }]
    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true,

                max: 100
            }
        }
    }
});
</script>

<?php
include("../includes/dashboard_footer.php");
?>