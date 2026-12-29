<?php
declare(strict_types=1);
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 1: Encapsulation - Test File

require_once 'StudentRecord.php';

$student = new StudentRecord("22486950", "Jephate Akroma Sam");

echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Student ID: " . $student->studentId . PHP_EOL;

echo "\n--- Adding Course Scores ---\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "DCIT 211 (invalid score): ";
var_dump($student->addScore("DCIT 211", 110));

echo "Invalid course code: ";
var_dump($student->addScore("DCIT201", 75));

echo "\n--- Testing Duplicate Course ---\n";

echo "Adding DCIT 201 again: ";
var_dump($student->addScore("DCIT 201", 90));

echo "\n--- Academic Results ---\n";

echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average Score: " . $student->getAverage() . PHP_EOL;
echo "Grade for DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "Grade for DCIT 211: " . $student->getGrade("DCIT 211") . PHP_EOL;

echo "\n--- Testing Empty Name ---\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}

echo "\n--- Testing Private Property ---\n";

try {
    var_dump($student->scores);
} catch (Error $error) {
    echo "Private property protected: "
        . $error->getMessage() . PHP_EOL;
}

echo "\n--- Testing Readonly Student ID ---\n";

try {
    $student->studentId = "12345678";
} catch (Error $error) {
    echo "Readonly property protected: "
        . $error->getMessage() . PHP_EOL;
}
