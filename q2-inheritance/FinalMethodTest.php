<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 2: Final Method Demonstration

declare(strict_types=1);

require_once 'Product.php';

class TestProduct extends Product
{
    public function getSku(): string
    {
        return "TEST-001";
    }
}