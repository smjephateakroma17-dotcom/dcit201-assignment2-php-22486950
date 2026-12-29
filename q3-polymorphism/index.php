<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 3: Polymorphism - Test File

declare(strict_types=1);

require_once 'PaymentMethod.php';
require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . PHP_EOL
        . "Amount: GHS " . number_format($amount, 2) . PHP_EOL
        . "Fee: GHS " . number_format($fee, 2) . PHP_EOL
        . "Total: GHS " . number_format($total, 2) . PHP_EOL;
}

echo "\n--- Creating Payment Methods ---\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ecobank")
];

echo "\n--- Checkout Results ---\n";

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);

    $totalFees += $payment->getFee(200.00);

    echo "-------------------------\n";
}

echo "Total Fees Collected: GHS "
    . number_format($totalFees, 2) . PHP_EOL;

echo "\n--- Testing Invalid Mobile Money Number ---\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}