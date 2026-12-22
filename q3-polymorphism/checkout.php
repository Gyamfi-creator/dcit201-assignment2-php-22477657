<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f\n" .
        "Payment Method: %s\n" .
        "Fee: GHS %.2f\n" .
        "Total: GHS %.2f\n",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
