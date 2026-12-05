<?php
if (
    !isset($_POST['name']) ||
    !isset($_POST['email']) ||
    !isset($_POST['subject']) ||
    !isset($_POST['message'])
) {
    echo "<script>
        alert('Please fill all the fields.');
        window.location.href='index.php';
    </script>";
    exit;
}

// Collect form data
$name = htmlspecialchars($_POST['name']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$subject = htmlspecialchars($_POST['subject']);
$message = htmlspecialchars($_POST['message']);

if (!$email) {
    echo "<script>
        alert('Invalid email address.');
        window.location.href='index.php';
    </script>";
    exit;
}

// Email Settings
$to = "info@bsgkarnataka.org";
$email_subject = "BS&G Karnataka Contact Form - $subject";
$email_from = "connect@bsgkarnataka.in"; 

$headers = "From: $email_from\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

// Email Body
$body = "
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> {$name}</p>
    <p><strong>Email:</strong> {$email}</p>
    <p><strong>Subject:</strong> {$subject}</p>
    <p><strong>Message:</strong><br>{$message}</p>
";

// Send Email
$sendMail = mail($to, $email_subject, $body, $headers);

if ($sendMail) {
    echo "<script>
        alert('Your message has been sent successfully.');
        window.location.href='index.php';
    </script>";
} else {
    echo "<script>
        alert('Failed to send message. Please try again later.');
        window.location.href='index.php';
    </script>";
}
?>
