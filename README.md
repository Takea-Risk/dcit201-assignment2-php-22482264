# DCIT 201 Assignment-2-php

**Name:** Emmanuel Essarkoh  
**Student ID:** 22482264  
**Repository:** https://github.com/Takea-Risk/DCIT201-assignment2-php-22482264


## Student Academic Records

### Running commands
```
cd Student Academic Records
php index.php
```

### Output
```
12345678 Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
DCIT 203 = 72: added
MATH 223 = 64.5: added
STAT 221 = 105: rejected
STAT 221 = -1: rejected
DCIT 201 again: rejected
dcit201 = 60: rejected
Courses: 3
Score for DCIT 201: 85
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 221: N/A
Caught: Student ID must be exactly 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Notes
private classes means only code inside the class can read or change a property also readonly means a property can be set once and never changed after that.


## Campus shop products

### Run commands
```
cd Campus shop products
php index.php
```

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB
New price: 1,800.00
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Modifications

I added a getSku() method to FoodItem to try to override it, then removed it:

```php
public function getSku(): string
{
    return "X";
}
```

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php 
```

Product declares getSku() as final, so no subclass may override it. PHP stops with a fatal error before the program even runs.

## Checkout Payment

### Run Command
```
cd Checkout Payment
php index.php
```

### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Notes
checkout() calls getName() and getFee() on whatever object it receives. Each class has its own version of these methods, and PHP runs the version that belongs to the object.

To add a gift voucher, I would write a new class ie; GiftVoucher,that implements PaymentMethod, with getName() and getFee(), and creates an object of it. checkout() hence  the interface and the other payment classes would not change.

## :Report Exporters

### Run commands
```
cd Report Exporters
php index.php
```

### Output
```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Sarpong,64

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Sarpong | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### My modification
I created an Exportable interface that requires every exporter to have an export() method and a getFileExtension() method.

I also created a Timestampable trait that adds the date when a report was generated.
export() is final because the order (header, rows, footer) must be the same for every report. formatHeader() and formatRow() are abstract because each format writes them differently, so every subclass must provide them.

## Conclusion
 I have learnt how to use classes, objects, constructors, interfaces, abstract classes, traits, inheritance and exception handling.Also the assignment has helped me understand how OOP can be used to organise programs and make code easier to maintain.

