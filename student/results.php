<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$student_id = $_SESSION['user_id'];

$results_query = mysqli_query(
    $conn,
    "SELECT results.*, quizzes.quiz_title
     FROM results

     INNER JOIN quizzes
     ON results.quiz_id = quizzes.id

     WHERE results.student_id='$student_id'

     ORDER BY results.id DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <h2 class="mb-4">
            My Quiz Results
        </h2>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-dark">

                    <tr>

                        <th>Quiz</th>

                        <th>Score</th>

                        <th>Percentage</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th>Certificate</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    while($result = mysqli_fetch_assoc($results_query)){
                    ?>

                    <tr>

                        <td>
                            <?php echo $result['quiz_title']; ?>
                        </td>

                        <td>

                            <?php
                            echo $result['score']
                            . "/"
                            . $result['total_questions'];
                            ?>

                        </td>

                        <td>

                            <?php
                            echo round(
                                $result['percentage'],
                                2
                            );
                            ?>%

                        </td>

                        <td>

                            <?php
                            if($result['status'] == 'Pass'){
                            ?>

                            <span class="badge bg-success">
                                Pass
                            </span>

                            <?php } else { ?>

                            <span class="badge bg-danger">
                                Fail
                            </span>

                            <?php } ?>

                        </td>

                        <td>

                            <?php
                            echo date(
                                "d M Y",
                                strtotime(
                                    $result['created_at']
                                )
                            );
                            ?>

                        </td>

                        <td>

                            <?php
                            if($result['status'] == 'Pass'){
                            ?>

                            <a href="generate_certificate.php?quiz_id=<?php echo $result['quiz_id']; ?>"
                               class="btn btn-success btn-sm">

                                Download

                            </a>

                            <?php } else { ?>

                            <button class="btn btn-secondary btn-sm"
                                    disabled>

                                Not Available

                            </button>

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