<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 
declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Efua Sarpong', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
