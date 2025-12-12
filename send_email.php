<?php
// Include database configuration (for consistency, though not strictly needed for mail)
include 'config.php';

// Set recipient email address
$to = 'ratriyuliyanti07@gmail.com';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'pesan', FILTER_SANITIZE_STRING);
    $subject = "Pesan dari CV Online - " . $name;
    $headers = "From: webmaster@example.com" . "\r\n" .
               "Reply-To: " . $to . "\r\n" . // Using the recipient as reply-to for simplicity
               "X-Mailer: PHP/" . phpversion();

    // Compose the email body
    $email_body = "Nama Pengirim: " . $name . "\n\n";
    $email_body .= "Pesan:\n" . $message;

    // Attempt to send email
    if (mail($to, $subject, $email_body, $headers)) {
        // Email sent successfully
        header("Location: kontak.html?status=success");
    } else {
        // Email sending failed
        header("Location: kontak.html?status=error");
    }
    exit;
} else {
    // Not a POST request, redirect back to contact page
    header("Location: kontak.html");
    exit;
}
?>
