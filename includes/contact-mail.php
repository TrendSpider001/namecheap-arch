
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';

function sendContactEmail(array $data, string $formType): bool
{
    try {
        $configFile = dirname(__DIR__) . '/mail-config.php';

        if (!is_file($configFile)) {
            throw new RuntimeException('mail-config.php not found');
        }

        $config = require $configFile;

        if (!is_array($config)) {
            throw new RuntimeException('Invalid mail configuration');
        }

        $required = [
            'host', 'port', 'encryption',
            'username', 'password',
            'from_email', 'from_name',
            'to_email', 'to_name'
        ];

        foreach ($required as $key) {
            if (!isset($config[$key]) || $config[$key] === '') {
                throw new RuntimeException("Missing mail configuration: {$key}");
            }
        }

        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $address = trim((string)($data['address'] ?? ''));
        $subject = trim((string)($data['subject'] ?? 'Website Contact Form'));
        $message = trim((string)($data['note'] ?? $data['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '') {
            throw new RuntimeException('Required form fields are missing');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Invalid sender email address');
        }

        $mail = new PHPMailer(true);

        $mail->SMTPDebug = 2;

        $mail->Debugoutput = function ($str, $level) {
        if (strpos($str, 'SERVER -> CLIENT:') !== false) {
        error_log('SMTP SERVER RESPONSE: ' . trim($str));
        }
        };
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->Port = (int)$config['port'];
        $mail->Timeout = 20;

        if ($config['encryption'] === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($config['encryption'] === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            throw new RuntimeException('Unsupported SMTP encryption');
        }

        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($config['to_email'], $config['to_name']);
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);

        $safe = function ($value) {
            return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        };

        $mail->Subject = 'New Website Inquiry: ' . $subject;

        $mail->Body =
            '<h2>New Website Inquiry</h2>' .
            '<p><strong>Form:</strong> ' . $safe($formType) . '</p>' .
            '<p><strong>Name:</strong> ' . $safe($name) . '</p>' .
            '<p><strong>Email:</strong> ' . $safe($email) . '</p>' .
            '<p><strong>Phone:</strong> ' . $safe($phone) . '</p>' .
            '<p><strong>Subject:</strong> ' . $safe($subject) . '</p>' .
            '<p><strong>Message:</strong></p>' .
            '<p><strong>Address:</strong> ' . $safe($address) . '</p>' .
            '<p>' . nl2br($safe($message)) . '</p>';

        $mail->AltBody =
            "New Website Inquiry\n" .
            "Form: {$formType}\n" .
            "Name: {$name}\n" .
            "Email: {$email}\n" .
            "Phone: {$phone}\n" .
            "Address: {$address}\n" .
            "Subject: {$subject}\n\n" .
            "Message:\n{$message}";

        $mail->send();

        error_log('Contact email successfully sent.');

        return true;

    } catch (Throwable $e) {
        error_log('CONTACT EMAIL FAILURE: ' . $e->getMessage());

        if (isset($mail) && $mail instanceof PHPMailer) {
            error_log('PHPMailer details: ' . $mail->ErrorInfo);
        }

        return false;
    }
}
