<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "|";
        foreach ($columns as $column) {
            $separator .= " --- |";
        }

        return "# " . $this->title . PHP_EOL
            . $header . PHP_EOL
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map('strval', $row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}