<?php
// Name: Silas Obeng | Student ID: 22483149 | Question 1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Shows whether a score was accepted or rejected
function tryScore(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code, $score: $result" . PHP_EOL;
}

$record = new StudentRecord('22483149', '  Silas Obeng  ');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo "Average with no scores: {$record->getAverage()}" . PHP_EOL;

echo PHP_EOL . "Valid scores" . PHP_EOL;
tryScore($record, 'DCIT 201', 85);
tryScore($record, 'DCIT 203', 72.5);
tryScore($record, 'MATH 223', 58);

echo PHP_EOL . "Invalid scores" . PHP_EOL;
tryScore($record, 'DCIT 205', 105);
tryScore($record, 'DCIT 201', 60);
tryScore($record, 'dcit201', 60);

echo PHP_EOL . "Results" . PHP_EOL;
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}" . PHP_EOL;
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}" . PHP_EOL;
}

echo PHP_EOL . "Cases that should fail" . PHP_EOL;

try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Private scores: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Readonly ID: {$e->getMessage()}" . PHP_EOL;
}
