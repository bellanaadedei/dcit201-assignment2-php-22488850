<?php
// Name: ISABELLA NAA DEDEI GODSON-AMAMOO
// Student ID: 22488850
// Question 4: Abstraction

declare(strict_types=1);

require __DIR__ . '/exporters.php';

chdir(__DIR__);   

$rows = [
    ['Student ID' => '10123456', 'Name' => 'Ama Mensah', 'Lab Score' => 18],
    ['Student ID' => '10234567', 'Name' => 'Kofi Boateng', 'Lab Score' => 15],
    ['Student ID' => '10345678', 'Name' => 'Esi Owusu', 'Lab Score' => 19],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-22'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-22'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-22');
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}//
