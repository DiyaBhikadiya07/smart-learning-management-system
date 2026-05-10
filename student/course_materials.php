<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$student_id = $_SESSION['user_id'];

$course_id = $_GET['course_id'];

$materials_query = mysqli_query(
    $conn,
    "SELECT * FROM materials
     WHERE course_id='$course_id'
     ORDER BY id DESC"
);
?>

<div class="container-fluid">

    <h2 class="mb-4">
        Course Materials
    </h2>

    <div class="row g-4">

        <?php
        while($material = mysqli_fetch_assoc($materials_query)){
        ?>

        <?php

        $material_id = $material['id'];

        // Check Completed

        $progress_query = mysqli_query(
            $conn,
            "SELECT * FROM course_progress

             WHERE student_id='$student_id'

             AND material_id='$material_id'"
        );

        $is_completed =
            mysqli_num_rows($progress_query);

        ?>

        <div class="col-lg-4">

            <div class="dashboard-card">

                <!-- PDF -->

                <?php
                if($material['material_type'] == 'pdf'){
                ?>

                <div class="text-center mb-4">

                    <i class="fa-solid fa-file-pdf
                              text-danger"
                       style="font-size:80px;"></i>

                </div>

                <?php } ?>

                <!-- VIDEO -->

                <?php
                if($material['material_type'] == 'video'){
                ?>

                <video controls
                       class="w-100 rounded-4 mb-3">

                    <source src="../uploads/videos/<?php echo $material['material_file']; ?>">

                </video>

                <?php } ?>

                <!-- Title -->

                <h4 class="fw-bold">

                    <?php echo $material['material_title']; ?>

                </h4>

                <!-- Complete Button -->

                <?php
                if(!$is_completed){
                ?>

                <a href="complete_material.php?course_id=<?php echo $course_id; ?>&material_id=<?php echo $material['id']; ?>"
                   class="btn btn-success w-100 mb-3">

                    Mark as Completed

                </a>

                <?php } else { ?>

                <button class="btn btn-secondary w-100 mb-3"
                        disabled>

                    Completed ✓

                </button>

                <?php } ?>

                <!-- PDF Download -->

                <?php
                if($material['material_type'] == 'pdf'){
                ?>

                <a href="../uploads/materials/<?php echo $material['material_file']; ?>"
                   class="btn btn-primary w-100"
                   download>

                    Download PDF

                </a>

                <?php } ?>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>