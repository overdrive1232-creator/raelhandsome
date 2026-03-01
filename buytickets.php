<?php
header("Location: viewflights.php");
mysqli_query($conn, $sql7);

include "db.php";
$user_id4 = $_POST['user_id5'];
$flight_id4 = $_POST['foreignfid'];
$card_number = $_POST['card_number'];
$card_pin = $_POST['card_pin'];
$ticket_quantity = $_POST['ticket_quantity'];

$sql7 = "INSERT INTO tickets(user_id, flight_id, card_number, card_pin, ticket_quantity)
VALUES('$user_id4','$flight_id4','$card_number','$card_pin','$ticket_quantity');";
mysqli_query($conn, $sql7);
?>
<?php
function paymongoRequest($url, $data, $secretKey) {
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Basic " . base64_encode($secretKey . ":")
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

/* ===========================
   1️⃣ Create Payment Method
=========================== */

$paymentMethodData = [
    "data" => [
        "attributes" => [
            "type" => "card",
            "details" => [
                "card_number" => $_POST['card_number'],
                "exp_month" => intval($_POST['exp_month']),
                "exp_year" => intval($_POST['exp_year']),
                "cvc" => $_POST['cvc']
            ]
        ]
    ]
];

$paymentMethod = paymongoRequest(
    "https://api.paymongo.com/v1/payment_methods",
    $paymentMethodData,
    $secretKey
);

if (isset($paymentMethod['data']['id'])) {
    $paymentMethodId = $paymentMethod['data']['id'];
} else {
    echo "<pre>";
    print_r($paymentMethod);
    exit;
}

/* ===========================
   2️⃣ Create Payment Intent
=========================== */

$paymentIntentData = [
    "data" => [
        "attributes" => [
            "amount" => 10000, // ₱100 = 10000 cents
            "currency" => "PHP",
            "payment_method_allowed" => ["card"],
            "payment_method_options" => [
                "card" => ["request_three_d_secure" => "any"]
            ]
        ]
    ]
];

$paymentIntent = paymongoRequest(
    "https://api.paymongo.com/v1/payment_intents",
    $paymentIntentData,
    $secretKey
);

$paymentIntentId = $paymentIntent['data']['id'];

/* ===========================
   3️⃣ Attach Payment Method
=========================== */

$attachData = [
    "data" => [
        "attributes" => [
            "payment_method" => $paymentMethodId
        ]
    ]
];

$attached = paymongoRequest(
    "https://api.paymongo.com/v1/payment_intents/$paymentIntentId/attach",
    $attachData,
    $secretKey
);

echo "<pre>";
print_r($attached);