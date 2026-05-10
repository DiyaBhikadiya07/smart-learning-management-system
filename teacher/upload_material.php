<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$teacher_id = $_SESSION['user_id'];

$courses_query = mysqli_query(
    $conn,
    "SELECT * FROM courses
     WHERE teacher_id='$teacher_id'"
);
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    Upload Study Material
                </h2>

                <form action="save_material.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <!-- Select Course -->

                    <div class="mb-3">

                        <label class="form-label">
                            Select Course
                        </label>

                        <select name="course_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select Course
                            </option>

                            <?php
                            while($course = mysqli_fetch_assoc($courses_query)){
                            ?>

                            <option value="<?php echo $course['id']; ?>">

                                <?php echo $course['course_title']; ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Material Title -->

                    <div class="mb-3">

                        <label class="form-label">
                            Material Title
                        </label>

                        <input type="text"
                               name="material_title"
                               class="form-control"
                               required>

                    </div>

                    <!-- Type -->

                    <div class="mb-3">

                        <label class="form-label">
                            Material Type
                        </label>

                        <select name="material_type"
                                class="form-select"
                                required>

                            <option value="">
                                Select Type
                            </option>

                            <option value="pdf">
                                PDF Notes
                            </option>

                            <option value="video">
                                Video
                            </option>

                        </select>

                    </div>

                    <!-- File -->

                    <div class="mb-4">

                        <label class="form-label">
                            Upload File
                        </label>

                        <input type="file"
                               name="material_file"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-primary px-5">

                        Upload Material

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>