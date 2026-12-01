
<?php
require_once __DIR__ . '/includes/contact-mail.php';

header('Content-Type: text/plain; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

if (sendContactEmail($_POST, 'Homepage Contact Form')) {
    http_response_code(200);
    exit('Message sent successfully.');
}

http_response_code(500);
exit('Email sending failed. Check the PHP error log.');
