<?php
include("../includes/dashboard_header.php");
include("../config/db.php");
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Add New Course
                </h2>

                <form action="save_course.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <!-- Course Title -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course Title
                        </label>

                        <input type="text"
                               name="course_title"
                               class="form-control"
                               required>

                    </div>

                    <!-- Course Description -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course Description
                        </label>

                        <textarea name="course_description"
                                  class="form-control"
                                  rows="5"
                                  required></textarea>

                    </div>

                    <!-- Course Duration -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course Duration
                        </label>

                        <input type="text"
                               name="course_duration"
                               class="form-control"
                               placeholder="Example: 3 Months"
                               required>

                    </div>

                    <!-- Course Category -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course Category
                        </label>

                        <select name="course_category"
                                class="form-select"
                                required>

                            <option value="">
                                Select Category
                            </option>

                            <option value="Programming">
                                Programming
                            </option>

                            <option value="Web Development">
                                Web Development
                            </option>

                            <option value="UI/UX Design">
                                UI/UX Design
                            </option>

                            <option value="Data Science">
                                Data Science
                            </option>

                        </select>

                    </div>

                    <!-- Thumbnail -->

                    <div class="mb-4">

                        <label class="form-label">
                            Course Thumbnail
                        </label>

                        <input type="file"
                               name="course_thumbnail"
                               class="form-control"
                               accept="image/*"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Add Course

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>