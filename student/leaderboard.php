<?php
include("../includes/dashboard_header.php");
include("../config/db.php");

$leaderboard_query = mysqli_query(
    $conn,
    "SELECT
        users.full_name,

        AVG(results.percentage)
        AS average_score,

        COUNT(results.id)
        AS total_attempts

     FROM results

     INNER JOIN users
     ON results.student_id = users.id

     GROUP BY results.student_id

     ORDER BY average_score DESC"
);
?>

<div class="container-fluid">

    <div class="dashboard-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>
                Student Leaderboard
            </h2>

            <span class="badge bg-primary p-3">

                Live Ranking

            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Rank</th>

                        <th>Student</th>

                        <th>Average Score</th>

                        <th>Total Attempts</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $rank = 1;

                    while($student = mysqli_fetch_assoc($leaderboard_query)){
                    ?>

                    <tr>

                        <td>

                            <?php
                            if($rank == 1){
                                echo "🥇";
                            }
                            elseif($rank == 2){
                                echo "🥈";
                            }
                            elseif($rank == 3){
                                echo "🥉";
                            }
                            else{
                                echo "#" . $rank;
                            }
                            ?>

                        </td>

                        <td>

                            <?php echo $student['full_name']; ?>

                        </td>

                        <td>

                            <?php
                            echo round(
                                $student['average_score'],
                                2
                            );
                            ?>%

                        </td>

                        <td>

                            <?php
                            echo $student['total_attempts'];
                            ?>

                        </td>

                    </tr>

                    <?php
                    $rank++;
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include("../includes/dashboard_footer.php");
?>