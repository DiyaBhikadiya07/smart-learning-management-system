<?php
include("../includes/dashboard_header.php");
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Create New Quiz
                </h2>

                <form action="save_quiz.php"
                      method="POST">

                    <!-- Quiz Title -->

                    <div class="mb-3">

                        <label class="form-label">
                            Quiz Title
                        </label>

                        <input type="text"
                               name="quiz_title"
                               class="form-control"
                               required>

                    </div>

                    <!-- Description -->

                    <div class="mb-4">

                        <label class="form-label">
                            Quiz Description
                        </label>

                        <textarea name="quiz_description"
                                  class="form-control"
                                  rows="5"
                                  required></textarea>

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Create Quiz

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>