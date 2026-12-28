<?php
// Name: Wilson Francisca Naa Ayorkor
// Student ID: 22435165
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', ' Ama Mensah ');
echo "Record: {$record->studentId}, {$record->getName()}\n";

$tests = [['DCIT 201', 85], ['MATH 223', 72.5], ['STAT 111',33], 
          ['DCIT 203', 105], ['DCIT 201', 60], ['dcit 201', 70]];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' :'rejested';
    echo "$code ($score): %result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 111', 'UGRC 150'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
