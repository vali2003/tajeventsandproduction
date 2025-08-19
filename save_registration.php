<?php
require('Razorpay/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_live_aUzp7Scfo7qzdL";
$keySecret = "7LrpZfGBYsHSoIN1JqoyjFpp";
$api = new Api($keyId, $keySecret);

// Function to handle file uploads
function handleUploads($files) {
    $uploadedPaths = [];
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($files['name'] as $key => $name) {
        $tmpName = $files['tmp_name'][$key];
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $uniqueName = uniqid("photo_") . "." . $ext;
        $targetPath = $uploadDir . $uniqueName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            $uploadedPaths[] = $targetPath;
        }
    }

    return implode(",", $uploadedPaths);
}

// Verify Razorpay payment signature
try {
    $attributes = [
        'razorpay_order_id' => $_POST['razorpay_order_id'],
        'razorpay_payment_id' => $_POST['razorpay_payment_id'],
        'razorpay_signature' => $_POST['razorpay_signature']
    ];
    $api->utility->verifyPaymentSignature($attributes);

    // Upload photos
    $photoPaths = handleUploads($_FILES['family_photos']);

    // Connect to database
    $conn = new mysqli("localhost", "tajeventsandproduction", "tajevents@2587", "tajeventsdb");
    if ($conn->connect_error) {
        die("DB Connection Failed: " . $conn->connect_error);
    }

    // Prepare insert
    $stmt = $conn->prepare("INSERT INTO registrations (name, email, phone, age, address, event, father_name, mother_name, marital_status, spouse_name, reason, payment_id, photo_paths) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssssssssss",
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['age'],
        $_POST['address'],
        $_POST['event'],
        $_POST['father_name'],
        $_POST['mother_name'],
        $_POST['marital_status'],
        $_POST['spouse_name'],
        $_POST['reason'],
        $_POST['razorpay_payment_id'],
        $photoPaths
    );

    if ($stmt->execute()) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $event = $_POST['event'];
        $phone = $_POST['phone'];
        $paymentId = $_POST['razorpay_payment_id'];

        // ✅ Send email to user
        $to = $email;
        $subject = "Welcome to Miss & Mrs Maharashtra 2025 - Registration Confirmation";
        $message = "Dear $name,

Thank you for registering for Miss & Mrs Maharashtra 2025.

We have received your details successfully. Our team will contact you shortly with the next steps.

Best regards,
Taj Events & Productions";

        $headers = "From: Taj Events & Productions <no-reply@tajeventsandproduction.com>\r\n";

        if (mail($to, $subject, $message, $headers)) {
            echo "✅ Confirmation email sent to $email.<br>";
        } else {
            echo "❌ Failed to send confirmation email to $email.<br>";
        }

        // ✅ Send admin notification via external email API
        $apiUrl = "https://mail.qishub.in/";
        $apiKey = "9da2cd116be1c9387a6fa846e890d841302bba8c7950add2214d63ee1526cce0";

        $adminMessage = "New registration received for Miss & Mrs Maharashtra 2025:\n\n" .
            "Name: $name\n" .
            "Email: $email\n" .
            "Phone: $phone\n" .
            "Event: $event\n" .
            "Payment ID: $paymentId\n";

        $emailData = [
            "api_key" => $apiKey,
            "to" => "operationtaj19@gmail.com",
            "subject" => "New Registration: Miss & Mrs Maharashtra 2025",
            "message" => $adminMessage
        ];

        $options = [
            "http" => [
                "header"  => "Content-Type: application/json",
                "method"  => "POST",
                "content" => json_encode($emailData),
            ],
        ];

        $context = stream_context_create($options);
        $result = file_get_contents($apiUrl, false, $context);

        if ($result !== false) {
            echo "✅ Admin notification sent via API.<br>";
        } else {
            echo "❌ Failed to notify admin via API.<br>";
        }

        echo "✅ Registration, Payment, and Photo Upload Successful!";
    } else {
        echo "❌ Database Insertion Failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo "❌ Payment Verification Failed!";
}
?>
