<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$query = mysqli_query(
    $conn,
    "SELECT courses.*,
            users.full_name

     FROM courses

     INNER JOIN users
     ON courses.teacher_id = users.id

     ORDER BY courses.id DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <h2 class="mb-4">
            Manage Courses
        </h2>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Thumbnail</th>

                        <th>Course</th>

                        <th>Teacher</th>

                        <th>Category</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    while($course = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td>

                            <img src="../uploads/course_thumbnails/<?php echo $course['course_thumbnail']; ?>"
                                 width="80"
                                 class="rounded">

                        </td>

                        <td>

                            <?php echo $course['course_title']; ?>

                        </td>

                        <td>

                            <?php echo $course['full_name']; ?>

                        </td>

                        <td>

                            <?php echo $course['course_category']; ?>

                        </td>

                        <td>

                            <?php
                            if($course['status'] == 'approved'){
                            ?>

                            <span class="badge bg-success">
                                Approved
                            </span>

                            <?php } else { ?>

                            <span class="badge bg-warning">
                                Pending
                            </span>

                            <?php } ?>

                        </td>

                        <td>

                            <?php
                            if($course['status'] == 'pending'){
                            ?>

                            <a href="approve_course.php?id=<?php echo $course['id']; ?>"
                               class="btn btn-success btn-sm">

                                Approve

                            </a>

                            <?php } ?>

                            <a href="delete_course.php?id=<?php echo $course['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this course?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>