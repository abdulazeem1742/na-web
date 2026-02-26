<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Start session to store messages
session_start();


// Include PHPMailer library files
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $recaptchaSecret = '6LeNOEUsAAAAAMqx4WXzhyR-bJwDvA74CYmfa8Nc';
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    // Make request to Google
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse");
    $responseKeys = json_decode($response, true);

    if (!$responseKeys["success"]) {
        // If reCAPTCHA failed
        $_SESSION['message'] = "Please complete the CAPTCHA to prove you are not a robot.";
        $_SESSION['message_type'] = "error";
        header("Location: contact-us.php");
        exit;
    }

    // 2. Proceed with your existing code if verification is successful
    $name = htmlspecialchars($_POST['fullName']);

    $name = htmlspecialchars($_POST['fullName']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $organization = htmlspecialchars($_POST['organization']);
    $sector = htmlspecialchars($_POST['sector']);
    $message = htmlspecialchars($_POST['message']);

    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.zoho.com'; // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'support@neurasafe.io'; // Your Gmail address
        $mail->Password = 'bwf0 zwL1 pHsQ';  // Your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use TLS encryption
        $mail->Port = 587;

        // Email sender and recipient settings
        $mail->setFrom('support@neurasafe.io', 'Neurasafe Website'); // From email and name
        $mail->addAddress('support@neurasafe.io', 'Neurasafe Inquiry Desk'); // Recipient email
        $mail->addReplyTo($email, $name); // Reply-to email and name

        // Email content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = "Neurasafe Website: Contact Form Submission from $name";
        $mail->Body    = "
            <h3>Contact Form Submission</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Organization:</strong> $organization</p>
            <p><strong>Message:</strong><br>$message</p>
        ";
        $mail->AltBody = "Name: $name\nPhone: $phone\nEmail: $email\nOrganization: $organization\nMessage: $message"; // Plain text for non-HTML email clients

        // Send the email
        $mail->send();

        // Store success message in the session
        $_SESSION['message'] = "Message Sent. Let’s Build Something Great.\n\nWe’ve got your details and we’re on it. A member of our team will be in touch soon to see how we can move things forward. No fluff, just real solutions.";
        $_SESSION['message_type'] = "success";
    } catch (Exception $e) {
        // Store error message in the session
        $_SESSION['message'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        $_SESSION['message_type'] = "error";
    }

    // Redirect back to the form page
    header("Location: contact-us.php");

    // header("Location: " . $_SERVER['HTTP_REFERER']);

    exit;    
} else {
    echo "Invalid request method.";
}
?>
