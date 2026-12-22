# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Isabella Naa Dedei Godson-Amamoo  
**Student ID:** 22488850
**Repository:** https://github.com/bellanaadedei/dcit201-assignment2-php-22488850

## How to run

From the top folder

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output

```
Record: 10123456 - Ama Mensah
Average with no scores: 0

addScore('DCIT 201', 84): added
addScore('DCIT 203', 77): added
addScore('MATH 223', 62.5): added
addScore('UGRC 210', 101): rejected
addScore('UGRC 210', -5): rejected
addScore('DCIT 201', 90): rejected
addScore('dcit201', 70): rejected

DCIT 201 score: 84
Courses: 3
Average: 74.5

Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 111: N/A

Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private access: Cannot access private property StudentRecord::$scores
Readonly change: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who can access** a property: only code inside the same class can read or change it. `readonly` controls **how often it can be written**: it is set once and can never be changed after that.

`$studentId` is `public readonly` because other code needs to read it, and reading it is harmless since nobody can change it. `$scores` is `private` because it must change as courses are added, but only through `addScore()`, which checks the course code, the range and duplicates. `readonly` would not work for `$scores`, because a readonly array cannot have items added after it is first set.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage

Checked on 2026-12-22
FD-001: not expired
FD-002: expired

After 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
Price: GHS 1,800.00

Bad discount: Discount must be from 0 to 100.

SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is `protected`, so it is visible in `Product` and in every class that extends it, including `SmartPhone`. `$sku` is `private`, so only code written inside `Product` can use it. A subclass must call the public `getSku()` instead.

I added this method to `FoodItem`:

```php
public function getSku(): string { return "X"; }
```

PHP stopped with:

```
PHP Fatal error:  Cannot override final method Product::getSku()
```

`getSku()` is declared `final`, which forbids any subclass from replacing it. PHP checks this when it loads the class, so the program does not run at all.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Rejected '12345': Phone number must be 10 digits starting with 0.
Rejected '2241234567': Phone number must be 10 digits starting with 0.
Rejected '02412345ab': Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and PHP runs the version that belongs to the class of the object passed in. Each class answers differently, so the result differs although `checkout()` never changes.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and create an object of it where it is used. I would not change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Student ID,Name,Lab Score
10123456,Ama Mensah,18
10234567,Kofi Boateng,15
10345678,Esi Owusu,19
Records: 3. Generated on 2026-12-22

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 10123456 | Ama Mensah | 18 |
| 10234567 | Kofi Boateng | 15 |
| 10345678 | Esi Owusu | 19 |

Records: 3. Generated on 2026-12-22

Saved: output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because the order of steps (header, rows, footer) must be the same for every exporter, so no subclass may change it. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs and the parent has no sensible default, so each subclass is forced to write its own.

- **Interface (`Exportable`)**: a contract saying what an exporter can do. `saveReport()` depends only on this, so it accepts any class that implements it.
- **Abstract class (`ReportExporter`)**: the shared code and data (title, date, the export steps, the footer), with gaps for subclasses to fill. It cannot be instantiated.
- **Trait (`Timestampable`)**: a small reusable method, `stamp()`, that can be added to any class, related or not, without inheritance.

Yes I used AI to help me check out the errors in the code when i tried to run it and it produced errors
