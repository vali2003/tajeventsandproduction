<?php
// submit.php

// Enable error reporting (for development)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data safely (use filter_input or sanitize as needed)
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $age = htmlspecialchars($_POST['age'] ?? '');
    $address = htmlspecialchars($_POST['address'] ?? '');
    $event = htmlspecialchars($_POST['event'] ?? '');
    $father_name = htmlspecialchars($_POST['father_name'] ?? '');
    $mother_name = htmlspecialchars($_POST['mother_name'] ?? '');
    $marital_status = htmlspecialchars($_POST['marital_status'] ?? '');
    $spouse_name = htmlspecialchars($_POST['spouse_name'] ?? '');
    $reason = htmlspecialchars($_POST['reason'] ?? '');
    $payment_id = htmlspecialchars($_POST['razorpay_payment_id'] ?? 'Not Available');

    // You can add code to handle uploaded files here (family_photos[])

    // Compose email message
    $to = "vaidyapady@gmail.com";
    $subject = "New Registration: Miss & Mrs India 2025";

    $message = "
    New registration details:

    Name: $name
    Email: $email
    Phone: $phone
    Age: $age
    Address: $address
    Event Category: $event

    Father's Name: $father_name
    Mother's Name: $mother_name
    Marital Status: $marital_status
    Spouse Name: $spouse_name

    Reason to participate: $reason

    Razorpay Payment ID: $payment_id
    ";

    // Email headers
    $headers = "From: no-reply@tajevents.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Send email
    $mail_sent = mail($to, $subject, $message, $headers);

    if ($mail_sent) {
        echo "<h2>Thank you for registering!</h2>";
        echo "<p>Your payment was successful and we have received your details.</p>";
    } else {
        echo "<h2>Sorry, there was an error sending your registration.</h2>";
        echo "<p>Please try again or contact support.</p>";
    }

} else {
    // Not a POST request
    header("Location: index.html");
    exit;
}
?>
