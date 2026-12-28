<?php
// Name: Silas Obeng | Student ID: 22483149 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Makes sure the output folder is created beside this file
chdir(__DIR__);

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    $path = saveReport($exporter, $rows, 'lab-scores');
    echo "Saved: $path" . PHP_EOL . PHP_EOL;
}

echo "Case that should fail" . PHP_EOL;

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
