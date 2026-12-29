<?php
declare(strict_types=1);

// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}