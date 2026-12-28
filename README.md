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

## Question 3: Polymorphism

### How to run

```bash
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Case that should fail
Invalid number: Phone number must be 10 digits starting with 0.
```

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()` on that object, and PHP runs the version written in that object's own class. So the code in `checkout()` stays the same while the name and fee change.

### Adding a gift voucher

I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`. To use it, I would include the file and create the object, for example in `index.php`. I would not need to change `checkout()`, the `PaymentMethod` interface or the other payment classes.

## Question 4: Abstraction

### How to run

```bash
cd q4-abstraction
php index.php
```

### Output

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,91
Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 91 |

Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.md

Case that should fail
Cannot instantiate abstract class ReportExporter
```

The saved files are in `q4-abstraction/output`.

### Why export() is final and the format methods are abstract

`export()` is `final` because the steps (header, rows, footer) must be the same for every report, so no subclass may change them. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs, so each subclass must write its own version.

### Interface, abstract class and trait

The `Exportable` interface says what an exporter can do, without any code. `saveReport()` depends only on it. The `ReportExporter` abstract class holds the shared code and properties (title, date, `export()` and the footer) and leaves the formatting to its subclasses. It cannot be instantiated. The `Timestampable` trait is a reusable piece of code, `stamp()`, that any class can include, even one outside this family.

## AI statement

I used Claude, an AI tool, but did not use the AI tool to write the code, and also help me with setup and error messages. I ran the programs on my own computer. also helped me installed the PHP
