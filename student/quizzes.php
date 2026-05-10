<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$quiz_query = mysqli_query(
    $conn,
    "SELECT * FROM quizzes
     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Available Quizzes</h2>

        <a href="results.php"
           class="btn btn-dark">

            View Results

        </a>

    </div>

    <div class="row g-4">

        <?php
        while($quiz = mysqli_fetch_assoc($quiz_query)){
        ?>

        <div class="col-lg-4">

            <div class="dashboard-card">

                <h4 class="fw-bold">

                    <?php echo $quiz['quiz_title']; ?>

                </h4>

                <p class="text-muted">

                    <?php
                    echo substr(
                        $quiz['quiz_description'],
                        0,
                        100
                    );
                    ?>...

                </p>

                <p>

                    <strong>
                        Questions:
                    </strong>

                    <?php echo $quiz['total_questions']; ?>

                </p>

                <a href="attempt_quiz.php?quiz_id=<?php echo $quiz['id']; ?>"
                   class="btn btn-primary w-100">

                    Start Quiz

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>