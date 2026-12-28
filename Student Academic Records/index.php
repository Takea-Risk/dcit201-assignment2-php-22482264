<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 |  
declare(strict_types=1);

require_once 'StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo $record->studentId . ' ' . $record->getName() . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('DCIT 203 = 72', $record->addScore('DCIT 203', 72));
show('MATH 223 = 64.5', $record->addScore('MATH 223', 64.5));
show('STAT 221 = 105', $record->addScore('STAT 221', 105));
show('STAT 221 = -1', $record->addScore('STAT 221', -1));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 = 60', $record->addScore('dcit201', 60));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
