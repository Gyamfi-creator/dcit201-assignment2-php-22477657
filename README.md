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


## Question 3: Polymorphism - Checkout Payment Methods

### How to Run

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

### How Polymorphism Works in checkout()

The checkout() function accepts any object that implements
the PaymentMethod interface.

Each payment class provides its own implementation of
getName() and getFee().

When checkout() calls these methods, PHP executes the
implementation belonging to the actual payment object.

This allows MobileMoney, CardPayment, CashPayment and
BankTransfer to produce different results even though
the checkout() function remains unchanged.

The function does not use if, switch or instanceof to
identify the payment type.

### Adding a New Payment Method

To support a new payment method such as a gift voucher,
a new GiftVoucher class would be created.

The class would implement the PaymentMethod interface
and provide its own getName() and getFee() methods.

A GiftVoucher object could then be passed directly
to the existing checkout() function.

There would be no need to modify checkout(), the
PaymentMethod interface or the existing payment classes.

This demonstrates polymorphism and makes the program
easier to extend and maintain.


## Question 4: Abstraction - Report Exporters

### How to Run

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

### Why export() Is Final

The export() method is declared final because every report
must follow the same sequence of generating a header,
formatting the rows and adding a footer.

Making the method final prevents subclasses from changing
this common sequence.

### Why formatHeader() and formatRow() Are Abstract

These methods are abstract because CSV and Markdown
reports require different formatting.

Each subclass must provide its own implementation
while following the common structure defined by
ReportExporter.

### Roles of the Interface, Abstract Class and Trait

#### Interface

The Exportable interface defines the methods that
every exporter must provide.

These methods are export() and getFileExtension().

#### Abstract Class

ReportExporter provides the common properties and
implementation shared by the report exporters.

It defines the general export process while allowing
subclasses to implement their own formatting.

It cannot be instantiated directly.

#### Trait

The Timestampable trait provides the reusable stamp()
method for generating timestamps.

It allows timestamp functionality to be reused
without requiring another parent class.

### Generated Files

- q4-abstraction/output/lab_scores.csv
- q4-abstraction/output/lab_scores.md
