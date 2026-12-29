<?php
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 4: Abstraction - Test File

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/' . $basename
        . '.' . $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($rows));

    return $filePath;
}

echo "\n--- Report Data ---\n";

$rows = [
    [
        "Student ID" => "22486950",
        "Name" => "Jephate Akroma Sam",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22486951",
        "Name" => "Student Two",
        "Course" => "DCIT 211",
        "Score" => 78
    ],
    [
        "Student ID" => "22486952",
        "Name" => "Student Three",
        "Course" => "DCIT 209",
        "Score" => 90
    ]
];

echo "\n--- Creating Exporters ---\n";

$csvExporter = new CsvExporter(
    "Student Academic Report",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "Student Academic Report",
    "2026-12-28"
);

echo "\n--- CSV Report Content ---\n";

echo $csvExporter->export($rows) . PHP_EOL;

echo "\n--- Markdown Report Content ---\n";

echo $markdownExporter->export($rows) . PHP_EOL;

echo "\n--- Saving CSV Report ---\n";

$csvPath = saveReport($csvExporter, $rows, "student-report");

echo "CSV saved to: " . $csvPath . PHP_EOL;

echo "\n--- Saving Markdown Report ---\n";

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student-report"
);

echo "Markdown saved to: " . $markdownPath . PHP_EOL;

echo "\n--- Testing Abstract Class ---\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );
} catch (Error $error) {
    echo "Abstract class protected: "
        . $error->getMessage() . PHP_EOL;
}