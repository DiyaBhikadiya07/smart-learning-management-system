<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$courses_query = mysqli_query(
    $conn,
    "SELECT * FROM courses
     WHERE status='approved'
     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <div class="row g-4">

        <?php
        while($course = mysqli_fetch_assoc($courses_query)){
        ?>

        <div class="col-lg-4 col-md-6">

            <div class="dashboard-card">

                <!-- Image -->

                <img src="../uploads/course_thumbnails/<?php echo $course['course_thumbnail']; ?>"
                     class="img-fluid rounded-4 mb-3"
                     style="height:220px;width:100%;object-fit:cover;">

                <!-- Category -->

                <span class="badge bg-primary mb-3">

                    <?php echo $course['course_category']; ?>

                </span>

                <!-- Title -->

                <h4 class="fw-bold">

                    <?php echo $course['course_title']; ?>

                </h4>

                <!-- Description -->

                <p class="text-muted">

                    <?php
                    echo substr(
                        $course['course_description'], 
                        0, 
                        100
                    );
                    ?>...

                </p>

                <!-- Duration -->

                <p>

                    <strong>Duration:</strong>

                    <?php echo $course['course_duration']; ?>

                </p>

                <a href="enroll_course.php?course_id=<?php echo $course['id']; ?>"
                   class="btn btn-primary w-100">

                    Enroll Now

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>