<?php
declare(strict_types=1);

// Name: Gyamfi Justice Yeboah
// Student ID: 22477657
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    [
        "Student ID" => "22477657",
        "Name" => "Kwame Mensah",
        "Score" => 85
    ],
    [
        "Student ID" => "22477658",
        "Name" => "Ama Boateng",
        "Score" => 92
    ],
    [
        "Student ID" => "22477659",
        "Name" => "Kofi Asante",
        "Score" => 76
    ]
];

$title = "DCIT 201 Lab Scores";
$date = "2026-12-22";

$csv = new CsvExporter($title, $date);

$markdown = new MarkdownExporter($title, $date);

echo "===== CSV REPORT =====\n";

echo $csv->export($rows);

echo "\n===== MARKDOWN REPORT =====\n";

echo $markdown->export($rows);

echo "\n===== SAVING REPORTS =====\n";

$csvPath = saveReport(
    $csv,
    $rows,
    "lab_scores"
);

$markdownPath = saveReport(
    $markdown,
    $rows,
    "lab_scores"
);

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " .
    $markdownPath . "\n";

echo "\n===== FILE EXTENSIONS =====\n";

echo "CSV Extension: " .
    $csv->getFileExtension() . "\n";

echo "Markdown Extension: " .
    $markdown->getFileExtension() . "\n";

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Abstract class cannot be instantiated: " .
        $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
