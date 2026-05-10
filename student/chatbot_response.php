<?php

include("../config/ai_config.php");

$message =
    trim($_POST['message']);

if(empty($message)){

    die("Message required");
}

// Prompt

$prompt = "

You are a helpful study assistant for students.

Answer clearly and simply.

Student Question:
$message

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

echo nl2br($text);
?>