# DCIT 201 – Assignment 2

## Object-Oriented Programming Principles in PHP

**University of Ghana**  
**Department of Computer Science**  
**First Semester, 2026/2027 Academic Year**

## Student Information

- **Name:** Gyamfi Justice Yeboah
- **Student ID:** 22477657
- **Course:** DCIT 201 – Programming I
- **GitHub repository:** [dcit201-assignment2-php-22477657](https://github.com/Gyamfi-creator/dcit201-assignment2-php-22477657)

## Project Overview

This project demonstrates the four principles of object-oriented programming in PHP: encapsulation, inheritance, polymorphism and abstraction. Each question is organized in its own folder and has a command-line test program in `index.php`.

## Requirements

- PHP 8.4 (tested using PHP 8.4.29 NTS on Windows)
- A terminal or PowerShell
- Git, if cloning the repository

No external PHP libraries or database are required. To check PHP, run `php -v`.

## Project Structure

```text
dcit201-assignment2-php-22477657/
├── README.md
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   ├── checkout.php
│   └── index.php
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    ├── saveReport.php
    ├── index.php
    └── output/
        ├── lab_scores.csv
        └── lab_scores.md
```

## How to Run the Project

After the project has been pushed to GitHub, it can be cloned using:

```bash
git clone https://github.com/Gyamfi-creator/dcit201-assignment2-php-22477657.git
cd dcit201-assignment2-php-22477657
```

If the project is already on your computer, open a terminal in the main project directory. Run each question independently from that directory:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Alternatively, enter the relevant question folder and run `php index.php`. Question 4 generates its reports in `q4-abstraction/output/`.

---

## Question 1: Encapsulation – Student Academic Record

The `StudentRecord` class protects student information and course scores through validation, private properties and a readonly student ID. It calculates the average and assigns grades using a `match` expression.

### How to Run

From the main project directory:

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

### Difference Between `private` and `readonly`

The `private` keyword controls access to a property. A private property can only be accessed directly within the class that declares it. The `readonly` keyword controls modification: once a readonly property has been initialized, it cannot be reassigned.

The `$studentId` property is public and readonly because other parts of the program need to read the student's ID, but the ID must not change after the record is created. The `$scores` property is private so that scores cannot be modified directly from outside the class. Scores must be added through `addScore()`, which validates course codes, score ranges and duplicates. This provides controlled access to the object's internal data.

---

## Question 2: Inheritance – Campus Shop Products

The `Product` class provides common properties and methods. `FoodItem` and `ElectronicItem` extend `Product`, while `SmartPhone` extends `ElectronicItem`. The subclasses reuse the inherited discount method and extend the product summary with their own details.

### How to Run

From the main project directory:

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

`SmartPhone` can access `$this->name` because the name property is declared protected in `Product`. Protected properties can be accessed within the declaring class and its subclasses, including subclasses further down the inheritance hierarchy.

However, `SmartPhone` cannot directly access `$this->sku` because it is private in `Product`. It can retrieve the SKU through the inherited public `getSku()` method.

### Final Method Override Test

From inside `q2-inheritance`, the following command attempts to override the final method without altering the working source files:

```bash
php -r "require 'Product.php'; class FoodItem extends Product { public function getSku(): string { return 'TEST'; } }"
```

Actual error:

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
```

This error occurs because `getSku()` is declared final in `Product`. Subclasses can inherit and call the method, but cannot override its implementation. The error is intentional. Unlike `getSku()`, `getSummary()` is not final because the subclasses must extend its behavior.

---

## Question 3: Polymorphism – Checkout Payment Methods

The `PaymentMethod` interface defines a common contract for mobile money, card, cash and bank transfer payments. Each class provides its own payment name and fee calculation. The `checkout()` function accepts any implementation of the interface.

### How to Run

From the main project directory:

```bash
cd q3-polymorphism
php index.php
```

### Program Output

```text
===== CHECKOUT PAYMENT METHODS =====

Amount: GHS 200.00
Payment Method: MTN Mobile Money (0240000000)
Fee: GHS 2.00
Total: GHS 202.00
-----------------------------------

Amount: GHS 200.00
Payment Method: Card Payment (**** 1111)
Fee: GHS 5.00
Total: GHS 205.00
-----------------------------------

Amount: GHS 200.00
Payment Method: Cash Payment
Fee: GHS 0.00
Total: GHS 200.00
-----------------------------------

Amount: GHS 200.00
Payment Method: Bank Transfer (GCB Bank)
Fee: GHS 3.50
Total: GHS 203.50
-----------------------------------

===== PAYMENT FEE SUMMARY =====
Total Payment Fees: GHS 10.50

===== INVALID PHONE NUMBER TEST =====
Invalid phone number rejected: Phone number must contain 10 digits starting with 0.

===== TESTING COMPLETED =====
```

### How Polymorphism Works in `checkout()`

The `checkout()` function accepts an object of type `PaymentMethod`. Every payment class implements the `getName()` and `getFee()` methods differently. When the function calls these methods, PHP selects the implementation belonging to the actual payment object at runtime.

As a result, the same checkout function produces different payment names, fees and totals without using `if`, `switch` or `instanceof` to identify a payment class.

### Adding a New Payment Method

To support gift vouchers, a new `GiftVoucher` class would implement `PaymentMethod` and define its own `getName()` and `getFee()` methods. A gift voucher object could then be added to the payment array or passed directly to `checkout()`.

The existing `checkout()` function, interface and payment classes would not need to change. This makes the system easier to extend and maintain.

---

## Question 4: Abstraction – Report Exporters

The abstract `ReportExporter` class defines a shared process for generating reports. `CsvExporter` and `MarkdownExporter` implement the formatting specific to their respective file types. The `Timestampable` trait provides the shared timestamp functionality, while `Exportable` defines the public contract.

### How to Run

From the main project directory:

```bash
cd q4-abstraction
php index.php
```

### Program Output

```text
===== CSV REPORT =====
"Student ID",Name,Score
22477657,"Kwame Mensah",85
22477658,"Ama Boateng",92
22477659,"Kofi Asante",76

Total Records: 3
Generated on 2026-12-22

===== MARKDOWN REPORT =====
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22477657 | Kwame Mensah | 85 |
| 22477658 | Ama Boateng | 92 |
| 22477659 | Kofi Asante | 76 |

Total Records: 3
Generated on 2026-12-22

===== SAVING REPORTS =====
CSV saved to: output/lab_scores.csv
Markdown saved to: output/lab_scores.md

===== FILE EXTENSIONS =====
CSV Extension: csv
Markdown Extension: md

===== ABSTRACT CLASS TEST =====
Abstract class cannot be instantiated: Cannot instantiate abstract class ReportExporter

===== TESTING COMPLETED =====
```

### Why `export()` Is Final and the Formatting Methods Are Abstract

The `export()` method is final because every exporter must follow the same sequence: create the header, format the rows and add the footer. Declaring it final prevents subclasses from overriding this common process.

The `formatHeader()` and `formatRow()` methods are abstract because CSV and Markdown require different formatting. Each concrete exporter must implement these methods according to its file format while reusing the shared export process.

### Roles of the Interface, Abstract Class and Trait

| Component | Role |
| --- | --- |
| `Exportable` interface | Defines the `export()` and `getFileExtension()` methods that exporters must provide. |
| `ReportExporter` abstract class | Provides shared properties, the common export algorithm and footer formatting, while requiring subclasses to implement their own header and row formatting. It cannot be instantiated directly. |
| `Timestampable` trait | Provides a reusable implementation of `stamp()` without requiring a separate parent class. |

### Generated Reports

- [CSV report](q4-abstraction/output/lab_scores.csv)
- [Markdown report](q4-abstraction/output/lab_scores.md)

Both files are generated automatically when the Question 4 test program runs. The reports use sample student data and a fixed date for reproducible output. The CSV includes the required footer metadata after the data rows.

---

## AI Usage Declaration

I used ChatGPT as a programming support tool during this assignment. It assisted with understanding object-oriented programming concepts, generating reference PHP implementations and example test cases, organizing the project, troubleshooting errors and preparing the documentation. I ran the programs in my local PHP environment and verified the displayed results.
