<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$paymentMethods = [
    new MobileMoney(Network::MTN, "0240000000"),
    new CardPayment("4111111111111111"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "===== CHECKOUT PAYMENT METHODS =====\n";

foreach ($paymentMethods as $method) {
    echo "\n" . checkout($method, $amount);

    $totalFees += $method->getFee($amount);

    echo "-----------------------------------\n";
}

echo "\n===== PAYMENT FEE SUMMARY =====\n";

echo "Total Payment Fees: GHS " .
    number_format($totalFees, 2) . "\n";

echo "\n===== INVALID PHONE NUMBER TEST =====\n";

try {
    $invalidPayment = new MobileMoney(
        Network::Telecel,
        "123456789"
    );
} catch (InvalidArgumentException $e) {
    echo "Invalid phone number rejected: " .
        $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
