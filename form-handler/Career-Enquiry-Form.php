<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Get form data
$name    = htmlspecialchars($_POST['name'] ?? '');
$email   = htmlspecialchars($_POST['email'] ?? '');
$mobile  = htmlspecialchars($_POST['mobile'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

// Google Sheet Integration
$googleSheetUrl = 'https://script.google.com/macros/s/AKfycbzgZnX944cuyqmTChA1mdsB-c0xR7UoiaLMR60Vgbphp_4l-OqS2SH4YMbWvLOzhjyxpw/exec';
$sheetData = [
    'name'   => $name,
    'email'  => $email,
    'mobile' => $mobile,
    'message'=> $message
];

$ch = curl_init($googleSheetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($sheetData));
$response = curl_exec($ch);
curl_close($ch);

// Email setup
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact.sadhisha@gmail.com';  // Replace with your email
    $mail->Password   = 'vesxfajyxyuggpid';           // App password (keep safe!)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('contact.sadhisha@gmail.com', 'Career Enquiry');
    $mail->addAddress('contact.sadhisha@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Career Enquiry";
    $mail->Body = "
        <h3>New Career Enquiry</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $mobile</p>
        <p><strong>Message:</strong> $message</p>
    ";

    // Attach resume if uploaded
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $uploadFilePath = $_FILES['attachment']['tmp_name'];
        $uploadFileName = $_FILES['attachment']['name'];
        $mail->addAttachment($uploadFilePath, $uploadFileName);
    }

    $mail->send();

    // ✅ Redirect to thank you page
    header('Location: http://localhost:5173/sadhisha-test/thank-you');
    exit;

} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
