<?php
// Name: ISABELLA NAA DEDEI GODSON-AMAMOO
// Student ID: 22488850
// Question 1: Encapsulation

declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10123456', '  Ama Mensah  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore('$code', $score): $result\n";
}

tryAdd($record, 'DCIT 201', 84);
tryAdd($record, 'DCIT 203', 77);
tryAdd($record, 'MATH 223', 62.5);  
tryAdd($record, 'UGRC 210', 101);   // above 100
tryAdd($record, 'UGRC 210', -5);    // below 0
tryAdd($record, 'DCIT 201', 90);    // duplicate
tryAdd($record, 'dcit201', 70);     // bad format

echo "\nDCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}\n";
}
