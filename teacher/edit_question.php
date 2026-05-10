<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM questions
     WHERE id='$id'"
);

$question = mysqli_fetch_assoc($query);
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Edit Question
                </h2>

                <form action="update_question.php"
                      method="POST">

                    <input type="hidden"
                           name="id"
                           value="<?php echo $question['id']; ?>">

                    <!-- Question -->

                    <div class="mb-3">

                        <label class="form-label">
                            Question
                        </label>

                        <textarea name="question"
                                  class="form-control"
                                  rows="3"
                                  required><?php echo $question['question']; ?></textarea>

                    </div>

                    <!-- Options -->

                    <div class="mb-3">

                        <input type="text"
                               name="option1"
                               class="form-control"
                               value="<?php echo $question['option1']; ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <input type="text"
                               name="option2"
                               class="form-control"
                               value="<?php echo $question['option2']; ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <input type="text"
                               name="option3"
                               class="form-control"
                               value="<?php echo $question['option3']; ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <input type="text"
                               name="option4"
                               class="form-control"
                               value="<?php echo $question['option4']; ?>"
                               required>

                    </div>

                    <!-- Correct Answer -->

                    <div class="mb-4">

                        <label class="form-label">
                            Correct Answer
                        </label>

                        <select name="correct_answer"
                                class="form-select"
                                required>

                            <option value="option1"
                                <?php
                                if($question['correct_answer'] == 'option1'){
                                    echo "selected";
                                }
                                ?>>
                                Option 1
                            </option>

                            <option value="option2"
                                <?php
                                if($question['correct_answer'] == 'option2'){
                                    echo "selected";
                                }
                                ?>>
                                Option 2
                            </option>

                            <option value="option3"
                                <?php
                                if($question['correct_answer'] == 'option3'){
                                    echo "selected";
                                }
                                ?>>
                                Option 3
                            </option>

                            <option value="option4"
                                <?php
                                if($question['correct_answer'] == 'option4'){
                                    echo "selected";
                                }
                                ?>>
                                Option 4
                            </option>

                        </select>

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Update Question

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>