<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 2: Inheritance

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2027-06-30"
);

$food2 = new FoodItem(
    "Fresh Milk",
    25.00,
    "FD-002",
    "2026-12-01"
);

$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy A56",
    3500.00,
    "SP-001",
    24,
    256
);

echo "===== CAMPUS SHOP PRODUCTS =====\n";

$products = [
    $food1,
    $food2,
    $electronic,
    $phone
];

foreach ($products as $product) {
    echo $product->getSummary() . "\n";
}

echo "\n===== EXPIRY CHECK =====\n";

$today = "2026-12-22";

echo "Today's Date: " . $today . "\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Fresh Milk expired: ";
var_dump($food2->isExpired($today));

echo "\n===== SMARTPHONE DISCOUNT =====\n";

echo "Original Price: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Discount: 10%\n";

echo "New Price: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

echo "\n===== INHERITANCE TEST =====\n";

echo "SmartPhone is a SmartPhone: ";
var_dump($phone instanceof SmartPhone);

echo "SmartPhone is an ElectronicItem: ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "Parent of SmartPhone: " .
    get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: " .
    get_parent_class(ElectronicItem::class) . "\n";

echo "Phone SKU: " . $phone->getSku() . "\n";

echo "\n===== TESTING COMPLETED =====\n";
