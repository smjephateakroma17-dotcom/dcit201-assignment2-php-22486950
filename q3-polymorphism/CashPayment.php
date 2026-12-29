<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}