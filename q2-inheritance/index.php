<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 2: Inheritance - Test File

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "\n--- Food Items ---\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-10");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-06-15");

echo $food1->getSummary() . PHP_EOL;
echo "Expired: " . ($food1->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo $food2->getSummary() . PHP_EOL;
echo "Expired: " . ($food2->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo "\n--- Electronic Item ---\n";

$television = new ElectronicItem(
    "Samsung Television",
    2500.00,
    "EL-001",
    24
);

echo $television->getSummary() . PHP_EOL;

echo "\n--- Smartphone ---\n";

$phone = new SmartPhone(
    "Samsung Galaxy S25",
    5000.00,
    "EL-002",
    24,
    256
);

echo $phone->getSummary() . PHP_EOL;

echo "\n--- Testing Smartphone Discount ---\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

echo "\n--- Testing Inheritance ---\n";

echo "Is Smartphone a Product? ";
var_dump($phone instanceof Product);

echo "Is Smartphone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: "
    . get_parent_class($phone) . PHP_EOL;

echo "\n--- Testing Private SKU Access ---\n";

echo "Smartphone SKU: " . $phone->getSku() . PHP_EOL;