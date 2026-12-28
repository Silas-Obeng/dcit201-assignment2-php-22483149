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
