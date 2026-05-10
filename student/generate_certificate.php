<?php

include("../config/db.php");

// TCPDF

require_once('../tcpdf/tcpdf.php');

$student_id = $_SESSION['user_id'];

$quiz_id = $_GET['quiz_id'];

// =========================
// CHECK RESULT
// =========================

$result_query = mysqli_query(
    $conn,
    "SELECT results.*,
            quizzes.quiz_title,
            users.full_name

     FROM results

     INNER JOIN quizzes
     ON results.quiz_id = quizzes.id

     INNER JOIN users
     ON results.student_id = users.id

     WHERE results.student_id='$student_id'

     AND results.quiz_id='$quiz_id'

     LIMIT 1"
);

if(mysqli_num_rows($result_query) == 0){

    die("Result not found!");
}

$data = mysqli_fetch_assoc($result_query);

// =========================
// PASS CHECK
// =========================

if($data['status'] != 'Pass'){

    die("Certificate available only for passed quizzes!");
}

// =========================
// CERTIFICATE CODE
// =========================

$certificate_code =
    "CERT-"
    . rand(10000,99999);

// Save Certificate Record

mysqli_query(
    $conn,
    "INSERT INTO certificates
    (
        student_id,
        quiz_id,
        certificate_code
    )

    VALUES
    (
        '$student_id',
        '$quiz_id',
        '$certificate_code'
    )"
);

// =========================
// CREATE PDF
// =========================

$pdf = new TCPDF();

$pdf->SetCreator('Study Portal');

$pdf->SetAuthor('Study Portal');

$pdf->SetTitle('Certificate');

$pdf->AddPage();

// Background

$pdf->SetFillColor(240,248,255);

$pdf->Rect(0,0,210,297,'F');

// Border

$pdf->SetDrawColor(37,99,235);

$pdf->SetLineWidth(3);

$pdf->Rect(10,10,190,277);

// Title

$pdf->SetFont('helvetica','B',28);

$pdf->Ln(20);

$pdf->Cell(
    0,
    20,
    'CERTIFICATE OF ACHIEVEMENT',
    0,
    1,
    'C'
);

// Subtitle

$pdf->SetFont('helvetica','',16);

$pdf->Ln(10);

$pdf->Cell(
    0,
    10,
    'This certificate is proudly presented to',
    0,
    1,
    'C'
);

// Student Name

$pdf->SetFont('helvetica','B',24);

$pdf->Ln(10);

$pdf->Cell(
    0,
    15,
    $data['full_name'],
    0,
    1,
    'C'
);

// Quiz

$pdf->SetFont('helvetica','',16);

$pdf->Ln(10);

$pdf->MultiCell(
    0,
    10,
    'For successfully completing the quiz "' .
    $data['quiz_title'] .
    '" with a score of ' .
    round($data['percentage'],2) .
    '%.',
    0,
    'C'
);

// Date

$pdf->Ln(20);

$pdf->Cell(
    0,
    10,
    'Date: ' . date("d M Y"),
    0,
    1,
    'C'
);

// Certificate Code

$pdf->Ln(10);

$pdf->Cell(
    0,
    10,
    'Certificate ID: ' . $certificate_code,
    0,
    1,
    'C'
);

// Signature

$pdf->Ln(30);

$pdf->SetFont('helvetica','B',14);

$pdf->Cell(
    0,
    10,
    'Study Portal Team',
    0,
    1,
    'C'
);

// OUTPUT PDF

$pdf->Output(
    'certificate.pdf',
    'I'
);
?>