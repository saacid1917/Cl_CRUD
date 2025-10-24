<?php


namespace App\Controllers;

use App\Controllers\BaseController;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once APPPATH . '../vendor/autoload.php';

class EmailController extends BaseController
{
    public function index()
    {
        // Display the send email form
        return view('/inc/header') . view('send_email'). view('/inc/footer');
    }
    public function saacid()
    {
        return view('/auth/login') . view('/auth/register');
    }

    public function sendEmail()
    {
        $to = $this->request->getPost('to');
        $message = $this->request->getPost('message');
    
        $mail = new PHPMailer(true); // PHPMailer object
    
        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'saacidfaarah4@gmail.com'; 
            $mail->Password = 'xojm aavb xash ykel'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
    
            // Email content
            $mail->setFrom('saacidfaarah4@gmail.com', 'Saacid');
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = 'Message from Saacid App';
            $mail->Body = nl2br($message);
    
            $mail->send();
            return redirect()->to('send-email')->with('success', 'Email sent successfully!');
        } catch (Exception $e) {
            return redirect()->to('send-email')->with('error', 'Email could not be sent. Mailer Error: ' . $mail->ErrorInfo);
        }
    }
    
}
