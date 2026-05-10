<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$quiz_id = $_GET['quiz_id'];

$quiz_query = mysqli_query(
    $conn,
    "SELECT * FROM quizzes
     WHERE id='$quiz_id'"
);

$quiz = mysqli_fetch_assoc($quiz_query);

$questions_query = mysqli_query(
    $conn,
    "SELECT * FROM questions
     WHERE quiz_id='$quiz_id'"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <!-- Header -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>

                    <?php echo $quiz['quiz_title']; ?>

                </h2>

                <p class="text-muted">

                    <?php echo $quiz['quiz_description']; ?>

                </p>

            </div>

            <!-- Timer -->

            <div class="bg-danger text-white px-4 py-2 rounded-4">

                Time Left:
                <span id="timer">
                    05:00
                </span>

            </div>

        </div>

        <!-- Quiz Form -->

        <form action="submit_quiz.php"
              method="POST"
              id="quizForm">

            <input type="hidden"
                   name="quiz_id"
                   value="<?php echo $quiz_id; ?>">

            <?php
            $question_number = 1;

            while($question = mysqli_fetch_assoc($questions_query)){
            ?>

            <div class="mb-5">

                <h5 class="fw-bold mb-3">

                    Q<?php echo $question_number; ?>.
                    <?php echo $question['question']; ?>

                </h5>

                <!-- Options -->

                <div class="form-check mb-2">

                    <input class="form-check-input"
                           type="radio"
                           name="answer[<?php echo $question['id']; ?>]"
                           value="option1"
                           required>

                    <label class="form-check-label">

                        <?php echo $question['option1']; ?>

                    </label>

                </div>

                <div class="form-check mb-2">

                    <input class="form-check-input"
                           type="radio"
                           name="answer[<?php echo $question['id']; ?>]"
                           value="option2">

                    <label class="form-check-label">

                        <?php echo $question['option2']; ?>

                    </label>

                </div>

                <div class="form-check mb-2">

                    <input class="form-check-input"
                           type="radio"
                           name="answer[<?php echo $question['id']; ?>]"
                           value="option3">

                    <label class="form-check-label">

                        <?php echo $question['option3']; ?>

                    </label>

                </div>

                <div class="form-check mb-2">

                    <input class="form-check-input"
                           type="radio"
                           name="answer[<?php echo $question['id']; ?>]"
                           value="option4">

                    <label class="form-check-label">

                        <?php echo $question['option4']; ?>

                    </label>

                </div>

            </div>

            <?php
            $question_number++;
            }
            ?>

            <button type="submit"
                    class="btn btn-success px-5">

                Submit Quiz

            </button>

        </form>

    </div>

</div>

<!-- TIMER SCRIPT -->

<script>

let timeLeft = 300;

const timer = document.getElementById("timer");

const quizForm = document.getElementById("quizForm");

const countdown = setInterval(function(){

    let minutes = Math.floor(timeLeft / 60);

    let seconds = timeLeft % 60;

    seconds = seconds < 10 ? "0" + seconds : seconds;

    timer.innerHTML = minutes + ":" + seconds;

    timeLeft--;

    if(timeLeft < 0){

        clearInterval(countdown);

        alert("Time Over! Quiz Auto Submitted.");

        quizForm.submit();
    }

},1000);

</script>

<?php
include("../includes/dashboard_footer.php");
?>