<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map('strval', $row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}