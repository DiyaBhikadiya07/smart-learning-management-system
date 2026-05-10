<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$student_id = $_SESSION['user_id'];

// Courses

$courses_query = mysqli_query(
    $conn,
    "SELECT courses.*

     FROM enrollments

     INNER JOIN courses
     ON enrollments.course_id = courses.id

     WHERE enrollments.student_id='$student_id'"
);
?>

<div class="container-fluid">

    <h2 class="mb-4">
        My Learning Progress
    </h2>

    <div class="row g-4">

        <?php
        while($course = mysqli_fetch_assoc($courses_query)){

            $course_id = $course['id'];

            // Total Materials

            $materials_query = mysqli_query(
                $conn,
                "SELECT * FROM materials
                 WHERE course_id='$course_id'"
            );

            $total_materials =
                mysqli_num_rows($materials_query);

            // Completed

            $completed_query = mysqli_query(
                $conn,
                "SELECT * FROM course_progress

                 WHERE student_id='$student_id'

                 AND course_id='$course_id'"
            );

            $completed_materials =
                mysqli_num_rows($completed_query);

            // Percentage

            if($total_materials > 0){

                $percentage =
                    ($completed_materials
                    / $total_materials) * 100;

            }else{

                $percentage = 0;
            }
        ?>

        <div class="col-lg-6">

            <div class="dashboard-card">

                <h4 class="fw-bold mb-3">

                    <?php echo $course['course_title']; ?>

                </h4>

                <!-- Progress Bar -->

                <div class="progress mb-3"
                     style="height:25px;">

                    <div class="progress-bar
                                progress-bar-striped
                                progress-bar-animated"

                         style="width:
                         <?php echo $percentage; ?>%;">

                        <?php
                        echo round($percentage,2);
                        ?>%

                    </div>

                </div>

                <p>

                    <strong>
                        Completed:
                    </strong>

                    <?php
                    echo $completed_materials;
                    ?>

                    /

                    <?php
                    echo $total_materials;
                    ?>

                    materials

                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>