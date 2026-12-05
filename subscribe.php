<?php
    $email_to = "connect@bsgkarnataka.in";
    $subscribe = isset($_POST['subscribe']) ? $_POST['subscribe'] : '';
    $created_date = date('Y-m-d h:i:s');
    $subject = 'Email Subscription From BSGKARNATAKA';
    
    // Message to include subscription details
    $message = "Hello Admin,\n\n";
    $message .= "A new user has subscribed to your BSGKARNATAKA:\n\n";
    $message .= "Subscription Email: $subscribe\n";
    $message .= "Date of Subscription: $created_date\n\n";
    $message .= "You can now engage them with your latest updates, news and offers.\n\n";
    $message .= "Best regards,\n";
    $message .= "BSGKARNATAKA Website Notification System\n";
    
    // From email address
    $from = "no-reply@bsgkarnataka.in";
    
    // Email headers
    $headers = "From: $from\r\n";
    $headers .= "Reply-To: $from\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Send the email
    if (mail($email_to, $subject, $message, $headers)) {
        echo "<script>
                alert('Your subscription has been sent successfully.');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Your subscription has failed. Please contact: 8884184240');
                window.location.href='index.php';
              </script>";
    }
?>
