<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$student_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT courses.*

     FROM enrollments

     INNER JOIN courses
     ON enrollments.course_id = courses.id

     WHERE enrollments.student_id='$student_id'

     ORDER BY enrollments.id DESC"
);
?>

<div class="container-fluid">

    <h2 class="mb-4">
        My Courses
    </h2>

    <div class="row g-4">

        <?php
        while($course = mysqli_fetch_assoc($query)){
        ?>

        <div class="col-lg-4">

            <div class="dashboard-card">

                <img src="../uploads/course_thumbnails/<?php echo $course['course_thumbnail']; ?>"
                     class="img-fluid rounded-4 mb-3"
                     style="height:220px;width:100%;object-fit:cover;">

                <h4 class="fw-bold">

                    <?php echo $course['course_title']; ?>

                </h4>

                <p class="text-muted">

                    <?php
                    echo substr(
                        $course['course_description'],
                        0,
                        100
                    );
                    ?>...

                </p>

                <a href="course_materials.php?course_id=<?php echo $course['id']; ?>"
                   class="btn btn-primary w-100">

                    Open Course

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>