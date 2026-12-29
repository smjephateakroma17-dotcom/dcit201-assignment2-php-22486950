<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}