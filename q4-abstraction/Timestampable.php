<?php
declare(strict_types=1);

// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}