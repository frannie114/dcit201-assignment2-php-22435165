<?php
// Name: Wilson Francisca Naa Ayorkor
// Student ID: 22435165
// Question 4

declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '12345678', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '23456789', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '34567890', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$date = date('Y-m-d');
foreach ([new CsvExporter('Lab Scores', $date), new MarkdownExporter('Lab Scores', $date)] as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
