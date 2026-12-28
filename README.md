# dcit201-assignment2-php-22435165
# DCIT 201 Assignment 2: PHP OOP

Name: Wilson Francisca Naa Ayorkor
Student ID: 22435165
Repository: https://github.com/frannie114/dcit201-assignment2-php-22435165.git

Requires PHP 8.1 or later.

Question
How to run
Output
Answer


Question 1
How to run:
`php q1-encapsulation/index.php`

Output:
Record: 12345678, Ama Mensah
DCIT 201 (85): %result
MATH 223 (72.5): %result
STAT 111 (33): %result
DCIT 203 (105): %result
DCIT 201 (60): %result
dcit 201 (70): %result
Courses: 3
Average: 63.5
DCIT 201 score: 85
DCIT 201 grade: A
MATH 223 grade: B
STAT 111 grade: F
UGRC 150 grade: N/A
Caught: ID must be 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId

Answer:
`private` controls **where** a property can be accessed: only inside its own class. `readonly` controls **how often** it can be written: once, after which it cannot change.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` must change as courses are added, so it cannot be readonly. It is private so every change goes through `addScore()`, which checks it.


Question 2
How to run:
`php q2-inheritance/index.php`

Output:
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-12-31
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 150.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24 months warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00, 24 months warranty, 128GB storage
New price: 1800
SmartPhone instanceof Product: yes
Parent of SmartPhone is ElectronicItem
Parent of ElectronicItem is Product

Answer:
`$name` is `protected`, so subclasses (including grandchildren such as `SmartPhone`) can use it. `$sku` is `private`, so only code inside `Product` can use it. Subclasses read it with `getSku()`.
Adding `getSku()` to `FoodItem` gives:

```PHP Fatal error:  Cannot override final method Product::getSku() in .../FoodItem.php on line 15
```
`getSku()` is `final` in `Product`, which forbids any subclass from redefining it.


Question 3
How to run: `php q3-polymorphism/index.php`

Output:
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.

Answer:
`checkout()` depends only on the `PaymentMethod` interface. It calls `getName()` and `getFee()`, and PHP runs the version belonging to the object's actual class.
For a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and create an object of it where needed. `checkout()`, the interface and the other payment classes do not change.


Question 4
How to run:`php q4-abstraction/index.php`

Output:
ID,Name,Score
12345678,Ama Mensah,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,91
Records: 3. Generated on 2026-12-28
Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-28
Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter

Answer:
`export()` is `final` so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version.
- The interface `Exportable` states what an exporter can do, and `saveReport()` depends only on it.
- The abstract class `ReportExporter` holds the shared data and steps, and cannot be instantiated.
- The trait `Timestampable` is reusable code that any class can include, without being its parent.

AI Statement:
I used Claude and Meta AI as study and debugging assistants for this assignment. It helped me understand the concepts.