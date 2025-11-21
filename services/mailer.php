<?php
namespace services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        try {
            $this->mail->isSMTP();
            $this->mail->Host       = $_ENV['MAIL_HOST']; 
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $_ENV['MAIL_USERNAME'];
            $this->mail->Password   = $_ENV['MAIL_PASSWORD'];
            $this->mail->CharSet    = 'UTF-8';
            $this->mail->Encoding   = 'base64';

            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $this->mail->Port       = 465;
            $this->mail->Timeout = 15;

            $this->mail->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);
        }
        catch (Exception $e) { throw new \Exception("Mailer Error en constructor: " . $e->getMessage()); }
    }

    public function sendFromDb(string $to, array $data)
    {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = $data['subject'] ?? '(Sin asunto)';
            $this->mail->Body    = $this->renderEmail($data);

            if ($this->mail->send()) { return true; }
            return "Error PHPMailer: " . $this->mail->ErrorInfo;
        }
        catch (Exception $e) { return "Excepción PHPMailer: " . $e->getMessage(); }
    }

    private function renderEmail(array $data): string
    {
        $linkPart = !empty($data['link']) 
            ? '<p><a href="'.htmlspecialchars($data['link']).'" style="color:#004080;font-weight:bold;">Haz clic aquí</a></p>' 
            : '';

        return '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
            body { font-family: Arial, Helvetica, sans-serif; background:#f7f7f7; margin:0; padding:0; }
            .container {  max-width:600px; margin:20px auto; background:#DEDAD2;; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
            .header {text-align:center; padding:20px; }
            .header img { max-width: 300px; }
            .body { padding:20px; font-size:15px; color:#333; }
            .body h2 { color:#004080; }
            .link{ padding-top: 20px; font-size: 50px; font-weight: 700; text-align: center; color: #004080}
            .footer { background:#f0f0f0; padding:10px; margin:20px; text-align:center; font-size:12px; color:#777; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <img src="https://system.ismo-col.com/'.str_replace('../','',$data['main_image']).'" alt="Header">
                </div>
                <div class="body">
                    <h2>'.$data['title'].'</h2>
                    '.$data['message'].'<br>
                <div class="link">
                    '.$data['link'].'
                </div>    
                </div>
                <div class="footer">
                    '.$data['footer'].'
                </div>
            </div>
        </body>
        </html>';
    }

}
