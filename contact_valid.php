<?php
session_start();   // 1️⃣ Always first

/* ================= CAPTCHA CHECK ================= */

if (!isset($_POST['captcha_answer']) || 
    intval($_POST['captcha_answer']) !== intval($_SESSION['captcha'])) {

    echo "<span style='color:red;'>Wrong captcha answer!</span>";
    exit;  // Stop script here
}

unset($_SESSION['captcha']);   // Remove captcha after checking

/* ================================================= */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/* SMTP CONFIG */
$smtpUser = "netcomenquiry@gmail.com";
$smtpPass = "lorxmjvbuvbepuqp";  // ⚠️ Put real app password here

/* FORM DATA */
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

$error = '';

if (!$name || !preg_match('/^[a-zA-Z\s]+$/', $name))
    $error .= "Enter a valid Name<br>";

if (!$phone || !preg_match('/^[0-9]{10}$/', $phone))
    $error .= "Enter a valid 10-digit Mobile Number<br>";

if (!$message)
    $error .= "Message is required<br>";

if ($error) {
    echo "<span style='color:red;'>$error</span>";
    exit;
}

/* SEND EMAIL */
try {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom($smtpUser, 'First Jump Swimming Academy');
    $mail->addAddress('info@firstjumpswimming.com');

    $mail->isHTML(true);
    $mail->Subject = "Website Enquiry - $subject";
    $mail->Body = "
        <table border='1' cellpadding='8'>
            <tr><th colspan='2'>Contact Form Submission</th></tr>
            <tr><td><strong>Name: </strong></td><td>{$name}</td></tr>
            <tr><td><strong>Phone: </strong></td><td>{$phone}</td></tr>
            <tr><td><strong>Message: </strong></td><td>".nl2br(htmlspecialchars($message))."</td></tr>
        </table>
    ";

    $mail->send();
    echo "<span style='color:green;'>Message Sent Successfully!</span>";

} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
