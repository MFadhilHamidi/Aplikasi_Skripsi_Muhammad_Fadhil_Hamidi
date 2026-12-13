<?php
require "vendor/autoload.php";
$mail = new PHPMailer\PHPMailer\PHPMailer(true);
try {
    $mail->SMTPDebug = 2;
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "dinnerdummy30@gmail.com";
    $mail->Password = "dummy123`$";
    $mail->SMTPSecure = "tls";
    $mail->Port = 587;
    $mail->setFrom("dinnerdummy30@gmail.com");
    $mail->addAddress("dinnerdummy30@gmail.com");
    $mail->Subject = "Test";
    $mail->Body = "Test";
    $mail->send();
    echo "OK";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
