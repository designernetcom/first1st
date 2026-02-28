<?php
session_start();   // Always first

/* ================= CAPTCHA CHECK ================= */

if (!isset($_POST['captcha_ans']) || 
    intval($_POST['captcha_ans']) !== intval($_SESSION['captcha'])) {

    echo "<span style='color:red;'>Wrong captcha answer!</span>";
    exit;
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
$smtpPass = "lorxmjvbuvbepuqp";   // ⚠️ Put Gmail App Password

/* FORM DATA */
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$error = '';

if (!$name || !preg_match('/^[a-zA-Z\s]+$/', $name))
    $error .= "Enter a valid Name<br>";

if (!$phone || !preg_match('/^[0-9]{10}$/', $phone))
    $error .= "Enter a valid 10-digit Mobile Number<br>";

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $error .= "Enter a valid Email Address<br>";

if (!$subject)
    $error .= "Please select a Subject<br>";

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
        <table border='1' cellpadding='8' style='border-collapse:collapse;'>
            <tr><th colspan='2'>Contact Form Submission</th></tr>
            <tr><td><strong>Name:</strong></td><td>{$name}</td></tr>
            <tr><td><strong>Email:</strong></td><td>{$email}</td></tr>
            <tr><td><strong>Phone:</strong></td><td>{$phone}</td></tr>
            <tr><td><strong>Subject:</strong></td><td>{$subject}</td></tr>
            <tr>
                <td><strong>Message:</strong></td>
                <td>".nl2br(htmlspecialchars($message))."</td>
            </tr>
        </table>
    ";

    $mail->send();
    echo "<span style='color:green;'>Message Sent Successfully!</span>";

} catch (Exception $e) {
    echo "<span style='color:red;'>Mailer Error: {$mail->ErrorInfo}</span>";
}
?>
