<?php
include("../includes/dashboard_header.php");
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    AI Quiz Generator
                </h2>

                <!-- Topic -->

                <div class="mb-3">

                    <label class="form-label">
                        Quiz Topic
                    </label>

                    <input type="text"
                           id="topic"
                           class="form-control"
                           placeholder="Example: HTML Basics">

                </div>

                <!-- Number -->

                <div class="mb-4">

                    <label class="form-label">
                        Number of Questions
                    </label>

                    <input type="number"
                           id="questionCount"
                           class="form-control"
                           value="5">

                </div>

                <!-- Button -->

                <button onclick="generateQuiz()"
                        class="btn btn-primary px-5">

                    Generate AI Questions

                </button>

                <!-- Result -->

                <div id="result"
                     class="mt-5"></div>

            </div>

        </div>

    </div>

</div>

<script>

async function generateQuiz(){

    const topic =
        document.getElementById("topic").value;

    const count =
        document.getElementById("questionCount").value;

    const resultDiv =
        document.getElementById("result");

    resultDiv.innerHTML =
        "<div class='alert alert-info'>Generating AI Questions...</div>";

    // Fetch

    const response =
        await fetch("generate_ai_quiz.php",{

            method: "POST",

            headers: {
                "Content-Type":"application/x-www-form-urlencoded"
            },

            body:
                "topic="
                + encodeURIComponent(topic)
                + "&count="
                + count
        });

    const data =
        await response.text();

    resultDiv.innerHTML = data;
}
</script>

<?php
include("../includes/dashboard_footer.php");
?>