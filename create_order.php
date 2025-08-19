<?php
require('Razorpay/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_live_aUzp7Scfo7qzdL";
$keySecret = "7LrpZfGBYsHSoIN1JqoyjFpp";
$api = new Api($keyId, $keySecret);

$amount = 299900; // ₹2999 in paise

$order = $api->order->create([
    'receipt' => 'order_' . time(),
    'amount' => $amount,
    'currency' => 'INR',
    'payment_capture' => 1 // Auto capture
]);

echo json_encode([
    "order_id" => $order['id'],
    "amount" => $amount
]);
