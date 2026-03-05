<?php
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'YOUR_EMAIL@gmail.com'; 
    $mail->Password = 'YOUR_APP_PASSWORD'; 
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('YOUR_EMAIL@gmail.com', 'Mijn Website');
    $mail->addAddress('test@example.com');
    $mail->Subject = 'Testmail';
    $mail->Body = 'PHPMailer werkt!';

    $mail->send();
    echo "Mail is verstuurd!";

} catch (Exception $e) {
    echo "FOUT: {$mail->ErrorInfo}";
}
