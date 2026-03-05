<?php
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        // SMTP instellingen
        $this->mail->isSMTP();
        $this->mail->Host       = 'smtp.gmail.com';
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = 'Cmoryc77@gmail.com';
        $this->mail->Password   = 'lknp yenk lwfm dclt';
        $this->mail->SMTPSecure = 'ssl';
        $this->mail->Port       = 465;
        $this->mail->setFrom('JOUW_EMAIL@gmail.com', 'Luxora Cinema');
    }

    public function sendTicketConfirmation($toEmail, $voorstelling, $aantal, $filmTitel)
    {
        try {
            $this->mail->addAddress($toEmail);
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Ticket bevestiging';
            $this->mail->Body = "
    <div style='font-family: Arial, sans-serif; color: #333;'>
        <h2 style='color: #2E86C1;'>Bedankt voor je bestelling!</h2>
        <p><strong>Film:</strong> {$filmTitel}</p>
        <p><strong>Voorstelling:</strong> {$voorstelling['datum']} om {$voorstelling['tijd']}</p>
        <p><strong>Zaal:</strong> {$voorstelling['zaal']}</p>
        <p><strong>Aantal tickets:</strong> {$aantal}</p>
        <p style='color: #e70000ff;'>Veel plezier!</p>
    </div>
";

            $this->mail->send();
        } catch (Exception $e) {
            error_log("Mail fout: " . $this->mail->ErrorInfo);
        }
    }
}
