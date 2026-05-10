<?php
include("../includes/dashboard_header.php");
?>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="dashboard-card">

                <h2 class="mb-4">
                    AI Study Assistant
                </h2>

                <!-- Chat Area -->

                <div id="chatBox"
                     style="
                     height:400px;
                     overflow-y:auto;
                     border:1px solid #ddd;
                     padding:20px;
                     border-radius:15px;
                     margin-bottom:20px;
                     ">

                </div>

                <!-- Input -->

                <div class="input-group">

                    <input type="text"
                           id="userMessage"
                           class="form-control"
                           placeholder="Ask anything about studies...">

                    <button onclick="sendMessage()"
                            class="btn btn-primary">

                        Send

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

async function sendMessage(){

    const input =
        document.getElementById("userMessage");

    const chatBox =
        document.getElementById("chatBox");

    const message =
        input.value;

    if(message.trim() === "") return;

    // User Message

    chatBox.innerHTML += `
    <div class="mb-3 text-end">

        <span class="badge bg-primary p-3">

            ${message}

        </span>

    </div>
    `;

    input.value = "";

    // Fetch AI

    const response =
        await fetch("chatbot_response.php",{

            method:"POST",

            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },

            body:
                "message="
                + encodeURIComponent(message)
        });

    const data =
        await response.text();

    // AI Message

    chatBox.innerHTML += `
    <div class="mb-3">

        <span class="badge bg-success p-3">

            ${data}

        </span>

    </div>
    `;

    // Scroll

    chatBox.scrollTop =
        chatBox.scrollHeight;
}
</script>

<?php
include("../includes/dashboard_footer.php");
?>