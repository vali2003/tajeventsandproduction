<?php
$conn = new mysqli("localhost", "tajeventsandproduction", "tajevents@2587", "tajeventsdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $age      = intval($_POST['age'] ?? 0);
    $address  = $_POST['address'] ?? '';
    $event    = $_POST['event'] ?? '';
    $father   = $_POST['father_name'] ?? '';
    $mother   = $_POST['mother_name'] ?? '';
    $marital  = $_POST['marital_status'] ?? '';
    $spouse   = $_POST['spouse_name'] ?? '';
    $reason   = $_POST['reason'] ?? '';
    $razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';

    $photoPaths = handleUploads($_FILES['family_photos']);

    $stmt = $conn->prepare("INSERT INTO registrations 
        (name, email, phone, age, address, event, father_name, mother_name, marital_status, spouse_name, reason, photo_paths, razorpay_payment_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisssssssss", $name, $email, $phone, $age, $address, $event, $father, $mother, $marital, $spouse, $reason, $photoPaths, $razorpay_payment_id);

    if ($stmt->execute()) {
        // Send Email via API
        $apiUrl = "https://mail.qishub.in/";
        $apiKey = "9da2cd116be1c9387a6fa846e890d841302bba8c7950add2214d63ee1526cce0";

//       $message = '
// $to = $email; // recipient email
// $subject = "Welcome to Miss & Mrs Maharashtra 2025 - Registration Confirmation";

// // Headers for HTML email
// $headers  = "MIME-Version: 1.0" . "\r\n";
// $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
// $headers .= "From: Taj Events & Productions <no-reply@tajeventsandproduction.com>" . "\r\n";

// // Send mail
// mail($to, $subject, $message, $headers);

// ';



$to = $email; // user's email address
$subject = "Welcome to Miss & Mrs Maharashtra 2025 - Registration Confirmation";

// Plain text message (no HTML)
$message = "Dear $name,

Thank you for registering for Miss & Mrs Maharashtra 2025.

We have received your details successfully. Our team will contact you shortly with the next steps.

Best regards,
Taj Events & Productions";

// Plain text headers
$headers = "From: Taj Events & Productions <no-reply@tajeventsandproduction.com>\r\n";

// Send mail
if (mail($to, $subject, $message, $headers)) {
    echo "✅ Plain text email sent successfully to $email.";
} else {
    echo "❌ Failed to send email.";
}

        $emailData = [
            "api_key" => $apiKey,
            "to" => "operationtaj19@gmail.com",
            "subject" => "New Registration: Miss & Mrs India 2025",
            "message" => $message
        ];

        $options = [
            "http" => [
                "header" => "Content-Type: application/json",
                "method" => "POST",
                "content" => json_encode($emailData),
            ],
        ];

        $context = stream_context_create($options);
        $result = file_get_contents($apiUrl, false, $context);

        echo "Success. Email Sent. Response: $result";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
