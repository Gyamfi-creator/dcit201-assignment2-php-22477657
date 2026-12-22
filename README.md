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


## Question 2: Inheritance - Campus Shop Products

### How to Run

```bash
cd q2-inheritance
php index.php
```

### Program Output

```text
===== CAMPUS SHOP PRODUCTS =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2027-06-30
Fresh Milk (FD-002) - GHS 25.00 | Expiry Date: 2026-12-01
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 12 months
Samsung Galaxy A56 (SP-001) - GHS 3500.00 | Warranty: 24 months | Storage: 256 GB

===== EXPIRY CHECK =====
Today's Date: 2026-12-22
Jasmine Rice expired: bool(false)
Fresh Milk expired: bool(true)

===== SMARTPHONE DISCOUNT =====
Original Price: GHS 3,500.00
Discount: 10%
New Price: GHS 3,150.00
Samsung Galaxy A56 (SP-001) - GHS 3150.00 | Warranty: 24 months | Storage: 256 GB

===== INHERITANCE TEST =====
SmartPhone is a SmartPhone: bool(true)
SmartPhone is an ElectronicItem: bool(true)
SmartPhone is a Product: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Phone SKU: SP-001

===== TESTING COMPLETED =====
```

### Protected and Private Properties

SmartPhone can access $this->name because the name property
is declared protected in the Product class.

Protected properties can be accessed within their declaring
class and its subclasses.

However, SmartPhone cannot directly access $this->sku because
the SKU property is declared private in Product.

Private properties can only be accessed directly within the
class that declares them. SmartPhone must therefore use the
inherited getSku() method to retrieve the SKU.

### Final Method Override Test

The following command was used to attempt to override getSku():

```bash
php -r "require 'Product.php'; class FoodItem extends Product { public function getSku(): string { return 'TEST'; } }"
```

The resulting error was:

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
```

This error occurs because getSku() is declared final in the
Product class. A final method can be inherited and called by
subclasses, but its implementation cannot be overridden.

### Inheritance Summary

FoodItem and ElectronicItem inherit from Product, while
SmartPhone inherits from ElectronicItem.

The applyDiscount() method is implemented once in Product
and reused by its subclasses without rewriting it.

This demonstrates code reuse, method overriding and
multilevel inheritance.
