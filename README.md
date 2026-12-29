# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

**Full Name:** Tindan Godfred  
**Student ID:** 22446349  

**Public Repository:** https://github.com/godfredtindan1-cmd/dcit201-assignment2-php-22446349  


---

## How to Run Each Question

All questions are designed to be run from the command line with PHP 8.1+.

```bash
# Question 1 – Encapsulation
cd q1-encapsulation
php index.php

# Question 2 – Inheritance
cd ../q2-inheritance
php index.php

# Question 3 – Polymorphism
cd ../q3-polymorphism
php index.php

# Question 4 – Abstraction
cd ../q4-abstraction
php index.php
```

---

## Output of Each Question

### Question 1 Output
```
=== Question 1: Encapsulation (Student Academic Record) ===

Created StudentRecord for Tindan Godfred (ID: 22446349)

Adding valid scores:
DCIT 201 = 85: SUCCESS
DCIT 203 = 72.5: SUCCESS
MATH 223 = 68: SUCCESS
STAT 223 = 91: SUCCESS

Attempting invalid operations:
Score above 100 (105): REJECTED
Duplicate course (DCIT 201): REJECTED
Badly formatted course code (dcit201): REJECTED
Badly formatted course code (DCIT201): REJECTED

Course count: 4
Average: 79.13
Grade DCIT 201: A
Grade DCIT 203: B
Grade MATH 223: C+
Grade STAT 223: A
Grade for missing course: N/A

=== Error handling demonstrations ===
Empty name rejected: Name cannot be empty.
Invalid student ID rejected: Student ID must be exactly 8 digits.

Note: $scores is private and cannot be accessed from outside the class.
Attempting $record->scores would produce a fatal error.
Note: $studentId is public readonly and cannot be changed after construction.
Attempting $record->studentId = '99999999' would produce a fatal error.

=== End of Question 1 tests ===
```

### Question 2 Output
```
=== Question 2: Inheritance (Campus Shop Products) ===

Product Summaries:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-015) - GHS 18.50 | Expires: 2025-12-01
HP Pavilion Laptop (EL-220) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy A54 (EL-SP-09) - GHS 3200.00 | Warranty: 12 months | Storage: 128GB

Expiry checks (today = 2026-12-28):
Jasmine Rice expired? NO
Fresh Milk expired? YES

Applying 15% discount to smartphone...
After discount: Samsung Galaxy A54 (EL-SP-09) - GHS 2720.00 | Warranty: 12 months | Storage: 128GB

Type checks:
SmartPhone instanceof Product? YES
SmartPhone instanceof ElectronicItem? YES
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product

=== End of Question 2 tests ===
```

### Question 3 Output
```
=== Question 3: Polymorphism (Checkout Payment Methods) ===

Checkout results for GHS 200.00:
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Error handling ===
Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.

=== End of Question 3 tests ===
```

### Question 4 Output
```
=== Question 4: Abstraction (Report Exporters) ===

--- CSV Export ---
studentId,name,course,score
22446349,Tindan Godfred,DCIT 201,85
22446350,Ama Mensah,DCIT 201,72
22446351,Kwame Asante,DCIT 201,91
Records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# Lab Scores

| studentId | name | course | score |
| --- | --- | --- | --- |
| 22446349 | Tindan Godfred | DCIT 201 | 85 |
| 22446350 | Ama Mensah | DCIT 201 | 72 |
| 22446351 | Kwame Asante | DCIT 201 | 91 |
Records: 3 | Generated on 2026-12-28

Saved CSV to: .../output/lab_scores.csv
Saved Markdown to: .../output/lab_scores.md

=== Error handling ===
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter

=== End of Question 4 tests ===
```

---

## Answers to “In your README” Questions

### Question 1 – Encapsulation
**Explain the difference between private and readonly, and why $studentId is public and readonly while $scores is private.**

- `private` means the property can only be accessed and modified from inside the class itself. Outside code cannot read or write it at all.
- `readonly` (introduced in PHP 8.1) means the property can be assigned only once (usually in the constructor) and then cannot be changed afterwards. It can still be public, so outside code can *read* it but cannot reassign it.

`$studentId` is made `public readonly` because:
- The ID is an identifying piece of information that other parts of the system legitimately need to read.
- Once a student record is created, the ID must never change (immutability).

`$scores` is `private` because:
- Scores are sensitive data that must only be modified through the controlled `addScore()` method (which validates course codes, ranges, and uniqueness).
- Direct external access would break encapsulation and allow invalid data to enter the object.

### Question 2 – Inheritance
**Explain why SmartPhone can use $this->name but not $this->sku. Then try to override getSku() in FoodItem, paste the error, and explain it.**

- `$name` is declared `protected` in `Product`, so any subclass (including `SmartPhone`) can access it via `$this->name`.
- `$sku` is declared `private` in `Product`, so it is visible only inside `Product`. Subclasses cannot access it directly; they must use the public getter `getSku()`.

If you try to override the `final` method `getSku()` in `FoodItem` (or any subclass), PHP produces a fatal error similar to:

```
Fatal error: Cannot override final method Product::getSku()
```

The `final` keyword deliberately prevents subclasses from changing the behaviour of `getSku()`. This guarantees that the SKU is always retrieved in the same way and cannot be altered or hidden by child classes.

### Question 3 – Polymorphism
**Explain how checkout() gives a different result for each object although its code never changes. Say what you would need to add, and what you would not need to change, to support a new payment type such as a gift voucher.**

`checkout()` is written against the `PaymentMethod` *interface*, not against any concrete class.  
When you pass a `MobileMoney`, `CardPayment`, `CashPayment` or `BankTransfer` object, the method calls `$method->getName()` and `$method->getFee()`.  
PHP looks up the *actual* class of the object at runtime and calls that class’s implementation of those methods. This is polymorphism (specifically, interface-based polymorphism / late binding).

To support a new payment type such as a Gift Voucher you would:
- **Add**: a new class `GiftVoucher` that implements `PaymentMethod` (providing its own `getName()` and `getFee()`).
- **Not need to change**: the `checkout()` function, the existing payment classes, or any code that already uses `checkout()`.

### Question 4 – Abstraction
**Explain why export() is final while formatHeader() and formatRow() are abstract. Compare the roles of the interface, the abstract class and the trait in your solution.**

- `export()` is marked `final` so that the overall algorithm (header → rows → footer) cannot be altered by subclasses. Subclasses are forced to reuse the same high-level process.
- `formatHeader()` and `formatRow()` are `abstract` because every concrete exporter must supply its own formatting logic; there is no sensible default. Making them abstract forces the subclasses to implement them.

Roles:
- **Interface (`Exportable`)**: Defines the public contract that any exporter must fulfil (`export()` and `getFileExtension()`). It allows code such as `saveReport()` to work with any exporter without knowing the concrete type.
- **Abstract class (`ReportExporter`)**: Provides the shared implementation of the export algorithm and the common properties (title, date). It also uses the trait. Subclasses only need to fill in the formatting details.
- **Trait (`Timestampable`)**: Supplies a reusable helper method (`stamp()`) that can be mixed into any class that needs a timestamp, without forcing a particular inheritance hierarchy.

---

## AI Tool Statement

No AI tool was used