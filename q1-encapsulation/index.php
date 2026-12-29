<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 1 - Encapsulation
 */

require_once 'StudentRecord.php';

echo "=== Question 1: Encapsulation (Student Academic Record) ===\n\n";

// Create a valid record
$record = new StudentRecord('22446349', 'Tindan Godfred');
echo "Created StudentRecord for {$record->getName()} (ID: {$record->studentId})\n\n";

// Valid scores
echo "Adding valid scores:\n";
echo "DCIT 201 = 85: " . ($record->addScore('DCIT 201', 85) ? 'SUCCESS' : 'FAILED') . "\n";
echo "DCIT 203 = 72.5: " . ($record->addScore('DCIT 203', 72.5) ? 'SUCCESS' : 'FAILED') . "\n";
echo "MATH 223 = 68: " . ($record->addScore('MATH 223', 68) ? 'SUCCESS' : 'FAILED') . "\n";
echo "STAT 223 = 91: " . ($record->addScore('STAT 223', 91) ? 'SUCCESS' : 'FAILED') . "\n\n";

// Rejections
echo "Attempting invalid operations:\n";
echo "Score above 100 (105): " . ($record->addScore('DCIT 205', 105) ? 'SUCCESS' : 'REJECTED') . "\n";
echo "Duplicate course (DCIT 201): " . ($record->addScore('DCIT 201', 90) ? 'SUCCESS' : 'REJECTED') . "\n";
echo "Badly formatted course code (dcit201): " . ($record->addScore('dcit201', 80) ? 'SUCCESS' : 'REJECTED') . "\n";
echo "Badly formatted course code (DCIT201): " . ($record->addScore('DCIT201', 80) ? 'SUCCESS' : 'REJECTED') . "\n\n";

// Average and grades
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade('DCIT 201') . "\n";
echo "Grade DCIT 203: " . $record->getGrade('DCIT 203') . "\n";
echo "Grade MATH 223: " . $record->getGrade('MATH 223') . "\n";
echo "Grade STAT 223: " . $record->getGrade('STAT 223') . "\n";
echo "Grade for missing course: " . $record->getGrade('DCIT 999') . "\n\n";

// try/catch demonstrations
echo "=== Error handling demonstrations ===\n";

// Empty name
try {
    $record->setName('   ');
    echo "Empty name accepted (should not happen)\n";
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Invalid student ID
try {
    $bad = new StudentRecord('123', 'Test Student');
    echo "Invalid ID accepted (should not happen)\n";
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . "\n";
}

// Trying to access private $scores (this will cause a fatal error if not caught properly;
// we demonstrate that direct access is not possible by commenting and explaining)
echo "\nNote: \$scores is private and cannot be accessed from outside the class.\n";
echo "Attempting \$record->scores would produce a fatal error.\n";

// Trying to change readonly $studentId
echo "Note: \$studentId is public readonly and cannot be changed after construction.\n";
echo "Attempting \$record->studentId = '99999999' would produce a fatal error.\n";

echo "\n=== End of Question 1 tests ===\n";
