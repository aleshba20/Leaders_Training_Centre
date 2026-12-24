<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

// ================= SMTP SETTINGS =================
$SMTP_HOST = 'mail.leaders.qa';
$SMTP_PORT = 465;
$SMTP_USER = 'alishba@leaders.qa';

// 🔴 CHANGE THIS TO YOUR REAL EMAIL PASSWORD
$SMTP_PASS = 'alishba@leaders.qa';

// 🔴 FOR TESTING (use Gmail first if needed)
$TO_EMAIL  = 'alishba@leaders.qa';
$TO_NAME   = 'Leaders Training Centre';

// =================================================

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Honeypot (anti-spam)
if (!empty($_POST['website'] ?? '')) {
    exit('Spam detected.');
}

// Get inputs
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if ($name === '' || $email === '' || $phone === '' || $message === '') {
    exit('❌ Missing required fields');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit(' Invalid email format');
}


$eName    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$eEmail   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$ePhone   = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$eMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));


$bodyHtml = "
<h2>New Contact Form Submission</h2>
<p><strong>Name:</strong> $eName</p>
<p><strong>Email:</strong> $eEmail</p>
<p><strong>Phone:</strong> $ePhone</p>
<hr>
<p>$eMessage</p>
";

$bodyText = "New Contact Form Submission\n"
          . "Name: $name\n"
          . "Email: $email\n"
          . "Phone: $phone\n\n"
          . "$message";

$mail = new PHPMailer(true);

try {
  
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = 'html';

    $mail->isSMTP();
    $mail->Host       = $SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = $SMTP_USER;
    $mail->Password   = $SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = $SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    // Sender & Receiver
    $mail->setFrom($SMTP_USER, 'Website Contact Form');
    $mail->addAddress($TO_EMAIL, $TO_NAME);
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'New Contact Message - ' . date('Y-m-d H:i:s');
    $mail->Body    = $bodyHtml;
    $mail->AltBody = $bodyText;

    // Send
    $mail->send();

    echo "<h1 style='color:green'>✅ EMAIL SENT SUCCESSFULLY</h1>";
    echo "<p>Check your inbox (and spam folder).</p>";

} catch (Exception $e) {
    echo "<h1 style='color:red'>❌ EMAIL FAILED</h1>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($mail->ErrorInfo) . "</p>";
}