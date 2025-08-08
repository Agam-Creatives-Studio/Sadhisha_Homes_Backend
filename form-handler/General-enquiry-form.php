<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Debug POST data (for testing)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
}

// Get form data
$name    = htmlspecialchars($_POST['name'] ?? '');
$email   = htmlspecialchars($_POST['email'] ?? '');
$mobile  = htmlspecialchars($_POST['mobile'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// Send Email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact.sadhisha@gmail.com';
    $mail->Password   = 'vesxfajyxyuggpid'; // App password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('contact.sadhisha@gmail.com', 'New Enquiry');
    $mail->addAddress('contact.sadhisha@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Enquiry Alert";
    $mail->Body = "
        <h3>New Enquiry</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $mobile</p>
        <p><strong>Message:</strong> $message</p>
    ";

    $mail->send();

    // Redirect to React Thank You page
    header('Location: http://localhost:5173/sadhisha-test/thank-you');
    exit;

} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>
