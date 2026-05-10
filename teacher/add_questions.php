<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$quiz_id = $_GET['quiz_id'];
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Add Question
                </h2>

                <form action="save_question.php"
                      method="POST">

                    <input type="hidden"
                           name="quiz_id"
                           value="<?php echo $quiz_id; ?>">

                    <!-- Question -->

                    <div class="mb-3">

                        <label class="form-label">
                            Question
                        </label>

                        <textarea name="question"
                                  class="form-control"
                                  rows="3"
                                  required></textarea>

                    </div>

                    <!-- Options -->

                    <div class="mb-3">
                        <input type="text"
                               name="option1"
                               class="form-control"
                               placeholder="Option 1"
                               required>
                    </div>

                    <div class="mb-3">
                        <input type="text"
                               name="option2"
                               class="form-control"
                               placeholder="Option 2"
                               required>
                    </div>

                    <div class="mb-3">
                        <input type="text"
                               name="option3"
                               class="form-control"
                               placeholder="Option 3"
                               required>
                    </div>

                    <div class="mb-3">
                        <input type="text"
                               name="option4"
                               class="form-control"
                               placeholder="Option 4"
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

                            <option value="">
                                Select Correct Answer
                            </option>

                            <option value="option1">
                                Option 1
                            </option>

                            <option value="option2">
                                Option 2
                            </option>

                            <option value="option3">
                                Option 3
                            </option>

                            <option value="option4">
                                Option 4
                            </option>

                        </select>

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Save Question

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>