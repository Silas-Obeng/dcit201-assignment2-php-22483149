# DCIT201 Assignment 2 (PHP)

- **Name:** Silas Obeng
- **Student ID:** 22483149
- **Repository:** https://github.com/Silas-Obeng/dcit201-assignment2-php-22483149

## Question 1: Encapsulation

### How to run

```bash
cd q1-encapsulation
php index.php
```

### Output

```
Student: Silas Obeng (22483149)
Average with no scores: 0

Valid scores
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 58: added

Invalid scores
DCIT 205, 105: rejected
DCIT 201, 60: rejected
dcit201, 60: rejected

Results
Score for DCIT 201: 85
Courses: 3
Average: 71.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: D+
Grade for STAT 111: N/A

Cases that should fail
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private scores: Cannot access private property StudentRecord::$scores
Readonly ID: Cannot modify readonly property StudentRecord::$studentId
```

### Private and readonly

`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls changes: the property can be set once and never changed afterwards.

`$studentId` is public readonly because other code may need to read it, but it must never change. `$scores` is private so that scores can only be added through `addScore()`, which checks them first. It cannot be readonly because the array changes each time a score is added.

## AI statement

I used Claude, an AI tool, but it did not write the code for me, and to help me with setup and error messages. I ran the programs on my own computer.

## Question 2: Inheritance

### How to run

```bash
cd q2-inheritance
php index.php
```

### Output

```
Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 1,800.00, 24 months warranty, 128GB storage

Expiry check on 2026-12-28
FD-001: not expired
FD-002: expired

10% discount on the phone
Galaxy A15 (PH-001) - GHS 1,620.00, 24 months warranty, 128GB storage
New price: GHS 1,620.00

Is a SmartPhone a Product?
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Cases that should fail
Bad discount: Discount must be from 0 to 100.
Bad date: Expiry date must be in Y-m-d format.
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so it can be used inside `Product` and every class that extends it, including `SmartPhone`, which extends it through `ElectronicItem`. `$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` reads the SKU through the public `getSku()` method.

### Overriding getSku() in FoodItem

I added a `getSku()` method to `FoodItem` and ran `php index.php`. PHP showed this error:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\user\dcit201-assignment2-php-22483149\q2-inheritance\FoodItem.php on line 22
```

`getSku()` is declared `final` in `Product`, which means no subclass is allowed to replace it. PHP stops before the program runs. I removed the method afterwards.
