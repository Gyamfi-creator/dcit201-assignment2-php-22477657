<?php
declare(strict_types=1);

// Name: Your Full Name
// Student ID: 22477657
// Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord(
    "22477657",
    "Kwame Mensah"
);

echo "===== STUDENT ACADEMIC RECORD =====\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n";

echo "\n===== EMPTY RECORD =====\n";

echo "Average: " . $student->getAverage() . "\n";

echo "\n===== ADDING VALID SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 76));
var_dump($student->addScore("DCIT 205", 68));
var_dump($student->addScore("MATH 233", 72));

echo "\n===== INVALID SCORES =====\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 207", 105));

echo "Negative score: ";
var_dump($student->addScore("DCIT 209", -10));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

echo "Invalid course code: ";
var_dump($student->addScore("dcit201", 80));

echo "\n===== ACADEMIC RESULTS =====\n";

echo "DCIT 201 Score: " .
    $student->getScore("DCIT 201") . "\n";

echo "Course Count: " .
    $student->getCourseCount() . "\n";

echo "Average Score: " .
    number_format($student->getAverage(), 2) . "\n";

echo "\n===== COURSE GRADES =====\n";

$courses = [
    "DCIT 201",
    "DCIT 203",
    "DCIT 205",
    "MATH 233",
    "DCIT 207"
];

foreach ($courses as $course) {
    echo $course . ": " .
        $student->getGrade($course) . "\n";
}

echo "\n===== EXCEPTION TESTS =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " .
        $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores protected: " .
        $e->getMessage() . "\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly ID protected: " .
        $e->getMessage() . "\n";
}

try {
    $invalidStudent = new StudentRecord(
        "12345",
        "Ama"
    );
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " .
        $e->getMessage() . "\n";
}

echo "\n===== NAME UPDATE =====\n";

$student->setName("  Kwame Asante Mensah  ");

echo "Updated Name: " .
    $student->getName() . "\n";

echo "\n===== TESTING COMPLETED =====\n";
