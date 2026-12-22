# DCIT 201 - Assignment 2

## Object-Oriented Programming Principles in PHP

University of Ghana
Department of Computer Science
2026/2027 Academic Year

## Student Information

- Name: Gyamfi Justice Yeboah
- Student ID: 22477657

## Questions

1. Encapsulation - Student Academic Record
2. Inheritance - Campus Shop Products
3. Polymorphism - Checkout Payment Methods
4. Abstraction - Report Exporters

## Requirements

PHP 8.4


## Question 1: Encapsulation - Student Academic Record

### How to Run

```bash
cd q1-encapsulation
php index.php
```

### Program Output

```text
===== STUDENT ACADEMIC RECORD =====
Student ID: 22477657
Student Name: Kwame Mensah

===== EMPTY RECORD =====
Average: 0

===== ADDING VALID SCORES =====
bool(true)
bool(true)
bool(true)
bool(true)

===== INVALID SCORES =====
Score above 100: bool(false)
Negative score: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

===== ACADEMIC RESULTS =====
DCIT 201 Score: 85
Course Count: 4
Average Score: 75.25

===== COURSE GRADES =====
DCIT 201: A
DCIT 203: B+
DCIT 205: C+
MATH 233: B
DCIT 207: N/A

===== EXCEPTION TESTS =====
Empty name rejected: Student name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly ID protected: Cannot modify readonly property StudentRecord::$studentId
Invalid ID rejected: Student ID must contain exactly 8 digits.

===== NAME UPDATE =====
Updated Name: Kwame Asante Mensah

===== TESTING COMPLETED =====
```

### Difference Between Private and Readonly

The private keyword restricts access to a property so that
it can only be accessed directly within its declaring class.

The readonly keyword prevents a property from being modified
after it has been initialized.

The studentId property is public and readonly because other
parts of the program should be able to read the student's ID
but must not be allowed to change it.

The scores property is private because course scores must
be protected from unauthorized modification. Scores can only
be added through the addScore() method, which validates the
course code, score range and duplicate courses.

This demonstrates encapsulation by protecting internal data
and providing controlled access through public methods.
