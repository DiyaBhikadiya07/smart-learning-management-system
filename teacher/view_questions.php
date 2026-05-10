<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$quiz_id = $_GET['quiz_id'];

$questions_query = mysqli_query(
    $conn,
    "SELECT * FROM questions
     WHERE quiz_id='$quiz_id'
     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>
                Quiz Questions
            </h2>

            <a href="add_questions.php?quiz_id=<?php echo $quiz_id; ?>"
               class="btn btn-primary">

                Add More Questions

            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="5%">#</th>

                        <th width="30%">Question</th>

                        <th width="35%">Options</th>

                        <th width="10%">Correct</th>

                        <th width="20%">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $count = 1;

                    while($question = mysqli_fetch_assoc($questions_query)){
                    ?>

                    <tr>

                        <td>
                            <?php echo $count; ?>
                        </td>

                        <!-- Question -->

                        <td>

                            <?php echo $question['question']; ?>

                        </td>

                        <!-- Options -->

                        <td>

                            <strong>1.</strong>
                            <?php echo $question['option1']; ?>
                            <br>

                            <strong>2.</strong>
                            <?php echo $question['option2']; ?>
                            <br>

                            <strong>3.</strong>
                            <?php echo $question['option3']; ?>
                            <br>

                            <strong>4.</strong>
                            <?php echo $question['option4']; ?>

                        </td>

                        <!-- Correct -->

                        <td>

                            <span class="badge bg-success">

                                <?php echo $question['correct_answer']; ?>

                            </span>

                        </td>

                        <!-- Actions -->

                        <td>

                            <a href="edit_question.php?id=<?php echo $question['id']; ?>"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="delete_question.php?id=<?php echo $question['id']; ?>&quiz_id=<?php echo $quiz_id; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this question?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php
                    $count++;
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>