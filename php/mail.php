<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/config.php";

require_once __DIR__ . "/../PHPMailer/src/Exception.php";
require_once __DIR__ . "/../PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/../PHPMailer/src/SMTP.php";

function sendOTP($toEmail, $toName, $otp)
{
    global $conn;

    /* ==========================================
       Read SMTP Settings From Database
    ========================================== */

    $result = $conn->query("SELECT * FROM smtp_settings LIMIT 1");

    if (!$result || $result->num_rows == 0) {

        return [
            "success" => false,
            "message" => "SMTP settings not found."
        ];

    }

    $smtp = $result->fetch_assoc();

    $smtpEmail = trim($smtp["email"]);
    $smtpPassword = trim($smtp["app_password"]);

    if (empty($smtpEmail) || empty($smtpPassword)) {

        return [
            "success" => false,
            "message" => "SMTP Email or App Password is empty."
        ];

    }

    $mail = new PHPMailer(true);

    try {

        /* ==========================================
           SMTP Configuration
        ========================================== */

        $mail->isSMTP();

        $mail->Host = "smtp.gmail.com";

        $mail->SMTPAuth = true;

        $mail->Username = $smtpEmail;

        $mail->Password = $smtpPassword;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        $mail->CharSet = "UTF-8";

        /* ==========================================
           Sender
        ========================================== */

        $mail->setFrom(
            $smtpEmail,
            "StudyIQ AI Quiz Generator"
        );

        /* ==========================================
           Receiver
        ========================================== */

        $mail->addAddress(
            $toEmail,
            $toName
        );

        $mail->isHTML(true);

        $mail->Subject = "StudyIQ Password Reset OTP";

        $mail->Body = "

        <h2>Password Reset</h2>

        <p>Hello <b>{$toName}</b>,</p>

        <p>Your OTP is:</p>

        <h1 style='color:#4f46e5;'>{$otp}</h1>

        <p>This OTP is valid for <b>10 minutes</b>.</p>

        <br>

        <p>StudyIQ AI Quiz Generator</p>

        ";

        $mail->AltBody =
        "Your OTP is {$otp}. It is valid for 10 minutes.";

        $mail->send();

        return [

            "success" => true,

            "message" => "OTP sent successfully."

        ];

    } catch (Exception $e) {

        return [

            "success" => false,

            "message" => $mail->ErrorInfo

        ];

    }
}