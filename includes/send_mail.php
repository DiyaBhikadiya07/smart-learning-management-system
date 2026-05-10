<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

include("../config/mail_config.php");

function sendMail(
    $to,
    $subject,
    $body
){

    $mail = new PHPMailer(true);

    try{

        // SMTP

        $mail->isSMTP();

        $mail->Host = MAIL_HOST;

        $mail->SMTPAuth = true;

        $mail->Username = MAIL_USERNAME;

        $mail->Password = MAIL_PASSWORD;

        $mail->SMTPSecure = 'tls';

        $mail->Port = MAIL_PORT;

        // Sender

        $mail->setFrom(
            MAIL_USERNAME,
            'Study Portal'
        );

        // Receiver

        $mail->addAddress($to);

        // Content

        $mail->isHTML(true);

        $mail->Subject = $subject;

        $mail->Body = $body;

        $mail->send();

        return true;

    }catch(Exception $e){

        return false;
    }
}
?>