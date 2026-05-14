<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Adjust path to vendor folder (if mail_config.php is in /actions, use ../vendor)
require __DIR__ . '/../vendor/autoload.php';

function getMailer() {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mail@gmail.com'; // Gmail address

        $mail->Password   = 'gmailapppassword';           // Gmail App Password

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Default "From" address
        $mail->setFrom('maill@gmail.com', 'ID Hackathon 2025');


    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
    }

    return $mail;
}

?>