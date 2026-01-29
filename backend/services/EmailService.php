<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Ticket.php';

$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    die('Please run "composer install" to install PHPMailer dependencies.');
}

class EmailService
{
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/email.php';
    }

    public function sendVerificationEmail(string $toEmail, string $toName, string $verificationCode): bool
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['smtp_host'];
            $mail->SMTPAuth = $this->config['smtp_auth'];
            $mail->Username = $this->config['smtp_username'];
            $mail->Password = $this->config['smtp_password'];
            $mail->SMTPSecure = $this->config['smtp_secure'];
            $mail->Port = $this->config['smtp_port'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your EventHub Account';
            $mail->Body = $this->getVerificationEmailTemplate($toName, $verificationCode);
            $mail->AltBody = "Hello $toName,\n\nYour verification code is: $verificationCode\n\nEnter this code to verify your EventHub account.\n\nIf you didn't create an account, please ignore this email.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }

    public function sendPasswordResetEmail(string $toEmail, string $toName, string $resetCode): bool
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['smtp_host'];
            $mail->SMTPAuth = $this->config['smtp_auth'];
            $mail->Username = $this->config['smtp_username'];
            $mail->Password = $this->config['smtp_password'];
            $mail->SMTPSecure = $this->config['smtp_secure'];
            $mail->Port = $this->config['smtp_port'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'Reset Your EventHub Password';
            $mail->Body = $this->getPasswordResetTemplate($toName, $resetCode);
            $mail->AltBody = "Hello $toName,\n\nYour password reset code is: $resetCode\n\nEnter this code to reset your EventHub password.\n\nIf you didn't request this, please ignore this email.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }

    public function sendTicketEmail(string $toEmail, string $toName, Event $event, Ticket $ticket): bool
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['smtp_host'];
            $mail->SMTPAuth = $this->config['smtp_auth'];
            $mail->Username = $this->config['smtp_username'];
            $mail->Password = $this->config['smtp_password'];
            $mail->SMTPSecure = $this->config['smtp_secure'];
            $mail->Port = $this->config['smtp_port'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'Your EventHub Ticket';
            $mail->Body = $this->getTicketEmailTemplate($toName, $event, $ticket);
            $mail->AltBody = "Hello $toName,\n\nYour ticket for {$event->title} is confirmed.\nDate: {$event->event_date} {$event->event_time}\nLocation: {$event->location}\nTicket ID: {$ticket->id}\n\nThank you for using EventHub.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }

    private function getVerificationEmailTemplate(string $name, string $code): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .code-box { background: white; border: 2px dashed #667eea; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                .code { font-size: 32px; font-weight: bold; color: #667eea; letter-spacing: 8px; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>EventHub</h1>
                    <p>Email Verification</p>
                </div>
                <div class='content'>
                    <p>Hello " . htmlspecialchars($name ?: 'there') . ",</p>
                    <p>Thank you for registering with EventHub! Please verify your email address by entering the code below:</p>
                    <div class='code-box'>
                        <div class='code'>" . htmlspecialchars($code) . "</div>
                    </div>
                    <p>This code will expire in 24 hours.</p>
                    <p>If you didn't create an account with EventHub, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " EventHub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    private function getPasswordResetTemplate(string $name, string $code): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .code-box { background: white; border: 2px dashed #667eea; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                .code { font-size: 32px; font-weight: bold; color: #667eea; letter-spacing: 8px; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>EventHub</h1>
                    <p>Password Reset</p>
                </div>
                <div class='content'>
                    <p>Hello " . htmlspecialchars($name ?: 'there') . ",</p>
                    <p>We received a request to reset your EventHub password. Use the code below to continue:</p>
                    <div class='code-box'>
                        <div class='code'>" . htmlspecialchars($code) . "</div>
                    </div>
                    <p>This code will expire in 24 hours.</p>
                    <p>If you didn't request a password reset, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " EventHub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    private function getTicketEmailTemplate(string $name, Event $event, Ticket $ticket): string
    {
        $priceLabel = $ticket->total_price > 0 ? '$' . number_format($ticket->total_price, 2) : 'Free';

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
                .ticket { background: white; padding: 16px; border-radius: 8px; margin: 20px 0; border: 1px solid #e2e8f0; }
                .ticket h2 { margin: 0 0 10px; color: #4c51bf; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>EventHub</h1>
                    <p>Your Ticket</p>
                </div>
                <div class='content'>
                    <p>Hello " . htmlspecialchars($name ?: 'there') . ",</p>
                    <p>Your ticket is confirmed. Details below:</p>
                    <div class='ticket'>
                        <h2>" . htmlspecialchars($event->title) . "</h2>
                        <p><strong>Date:</strong> " . htmlspecialchars($event->event_date) . " " . htmlspecialchars($event->event_time) . "</p>
                        <p><strong>Location:</strong> " . htmlspecialchars($event->location) . "</p>
                        <p><strong>Ticket ID:</strong> " . htmlspecialchars((string) $ticket->id) . "</p>
                        <p><strong>Total:</strong> " . htmlspecialchars($priceLabel) . "</p>
                    </div>
                    <p>We look forward to seeing you!</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " EventHub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
}
