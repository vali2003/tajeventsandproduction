<?php
require('Razorpay/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_live_jVyI42P9XOHK9N";
$keySecret = "YOUR_KEY_SECRET";
$api = new Api($keyId, $keySecret);

$paymentId = $_POST['razorpay_payment_id'];
$orderId = $_POST['razorpay_order_id'];
$signature = $_POST['razorpay_signature'];

try {
    $attributes = [
        'razorpay_order_id' => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature' => $signature
    ];
    $api->utility->verifyPaymentSignature($attributes);

    // ✅ Store user registration & payment in DB
    // save $_POST['name'], $_POST['email'], etc.

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
