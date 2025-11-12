<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


function send_verification_code($getname, $getemail, $verificaitoncode)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = SMTPHOST;
    $mail->SMTPAuth = true;

    // enter your email here
    $mail->Username = SMTP_USERNAME;

    // enter your app passsword
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_ENCRYPTION;
    $mail->Port = SMTP_PORT;

    // enter your email here
    $mail->setFrom(SMTP_USERNAME, SMTP_SENDER_EMAIL_ADDRESS);

    $mail->addAddress($getemail);
    $mail->isHTML(true);
    $data = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $mail->Subject = "Refers security !";
    $mail->Body = "<b>Dear $getname</b>
    <p>This is an authentic security notificaiton form refers.</p>
    <br>
    <p><b>$verificaitoncode</b> is your verificaiton code.</p>";
    if ($mail->send()) {
        return true;
    } else {
        return false;
    }
}
