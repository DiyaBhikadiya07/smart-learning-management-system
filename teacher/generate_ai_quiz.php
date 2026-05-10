<?php

include("../config/ai_config.php");

$topic = trim($_POST['topic']);

$count = intval($_POST['count']);

// Validation

if(empty($topic)){

    die("
    <div class='alert alert-danger'>
        Topic required!
    </div>
    ");
}

// Prompt

$prompt = "

Generate $count multiple choice quiz questions about $topic.

Format exactly like this:

Question: ...
A. ...
B. ...
C. ...
D. ...
Answer: ...

";

// API URL

$url =
"https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key="
. GEMINI_API_KEY;

// Data

$data = [

    "contents" => [[

        "parts" => [[
            "text" => $prompt
        ]]
    ]]
];

// CURL

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt(
    $ch,
    CURLOPT_HTTPHEADER,
    ["Content-Type: application/json"]
);

curl_setopt(
    $ch,
    CURLOPT_POSTFIELDS,
    json_encode($data)
);

$response = curl_exec($ch);

curl_close($ch);

// Decode

$result =
    json_decode($response, true);

// Output

$text =
$result['candidates'][0]['content']['parts'][0]['text']
?? "No response";

echo "

<div class='alert alert-success'>

<pre style='white-space:pre-wrap;font-family:inherit;'>

$text

</pre>

</div>

";
?>