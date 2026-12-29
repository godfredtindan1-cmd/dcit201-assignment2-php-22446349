<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 4 - Abstraction
 */

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

echo "=== Question 4: Abstraction (Report Exporters) ===\n\n";

$rows = [
    ['studentId' => '22446349', 'name' => 'Tindan Godfred', 'course' => 'DCIT 201', 'score' => 85],
    ['studentId' => '22446350', 'name' => 'Ama Mensah', 'course' => 'DCIT 201', 'score' => 72],
    ['studentId' => '22446351', 'name' => 'Kwame Asante', 'course' => 'DCIT 201', 'score' => 91],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$md  = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "--- CSV Export ---\n";
echo $csv->export($rows) . "\n\n";

echo "--- Markdown Export ---\n";
echo $md->export($rows) . "\n\n";

// Save both files
$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath  = saveReport($md, $rows, 'lab_scores');

echo "Saved CSV to: $csvPath\n";
echo "Saved Markdown to: $mdPath\n\n";

// Cannot instantiate abstract class
echo "=== Error handling ===\n";
try {
    // This will fail at parse/runtime because ReportExporter is abstract
    $abstract = new ReportExporter('Test', '2026-12-28');
    echo "Abstract class instantiated (should not happen)\n";
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated: " . $e->getMessage() . "\n";
}

echo "\n=== End of Question 4 tests ===\n";
