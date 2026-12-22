<?php
// Prevent direct access via GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact');
    exit;
}

// Configuration
$to = 'support@jsonsuit.com';

// Get form data and sanitize
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$subject_type = htmlspecialchars(trim($_POST['subject'] ?? 'Contact Form'));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

// Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    header('Location: /contact?error=missing');
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /contact?error=email');
    exit;
}

// Build email subject and body
$email_subject = "[$subject_type] New message from $name - JSON Suite";

$email_body = "You have received a new message from the JSON Suite contact form.\n\n";
$email_body .= "=================================\n";
$email_body .= "Name: $name\n";
$email_body .= "Email: $email\n";
$email_body .= "Subject: $subject_type\n";
$email_body .= "=================================\n\n";
$email_body .= "Message:\n\n";
$email_body .= $message;
$email_body .= "\n\n=================================\n";
$email_body .= "Sent from: https://jsonsuit.com/contact\n";
$email_body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";
$email_body .= "Time: " . date('Y-m-d H:i:s') . " UTC\n";

// Email headers - use the destination email as From to avoid spam filters
$headers = array(
    'From' => 'JSON Suite <support@jsonsuit.com>',
    'Reply-To' => "$name <$email>",
    'X-Mailer' => 'PHP/' . phpversion(),
    'Content-Type' => 'text/plain; charset=UTF-8',
    'MIME-Version' => '1.0'
);

// Send email
$success = mail($to, $email_subject, $email_body, $headers);

// If mail() fails, try alternative method
if (!$success) {
    // Try with simple string headers
    $simple_headers = "From: support@jsonsuit.com\r\n";
    $simple_headers .= "Reply-To: $email\r\n";
    $simple_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    $success = mail($to, $email_subject, $email_body, $simple_headers);
}

// Redirect based on result
if ($success) {
    header('Location: /contact?success=true');
} else {
    // Log error for debugging
    error_log("Contact form mail failed - To: $to, From: $email, Subject: $email_subject");
    header('Location: /contact?error=send');
}
exit;
?>
