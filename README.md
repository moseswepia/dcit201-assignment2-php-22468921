# DCIT 201 Assignment 2 — PHP OOP

**Name:** Aberiyele Moses Wepia  
**Student ID:** 22468921  
**Public repository:** https://github.com/moseswepia/dcit201-assignment2-php-22468921



## Requirements

PHP 8.1 or later (enums and readonly properties are used). Run each question from the repository root:

```sh
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Each PHP file starts with `declare(strict_types=1);`. The examples below are the expected command-line output. Exact error wording can vary slightly by PHP version.

## Question 1 — Encapsulation

### Output

```text
Student: Aberiyele Moses Wepia (22468921)
Add DCIT 201: accepted
Add DCIT 202: accepted
Add DCIT 203: accepted
Above 100: rejected
Duplicate DCIT 201: rejected
Bad course code: rejected
Course count: 3
Average: 75.33
Grade DCIT 201: A
Grade DCIT 202: B+
Grade DCIT 203: C+
Grade DCIT 299: N/A
Empty name: rejected (Name cannot be empty.)
Access private scores: rejected (Cannot access private property StudentRecord::$scores)
Change readonly studentId: rejected (Cannot modify readonly property StudentRecord::$studentId)
```

### Private vs readonly

`private` controls visibility: only code inside `StudentRecord` can access `$scores`. `readonly` allows a property to be initialized once and then prevents reassignment; it does not hide the property. `$studentId` is public and readonly so callers can read the fixed ID, while `$scores` is private so callers must use the validating score methods and cannot bypass their rules.

## Question 2 — Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2024-12-31
Granola Bar (FD-002) - GHS 8.50 | Expires: 2027-06-30
Laptop (EL-010) - GHS 4500.00 | Warranty: 24 months
SmartPhone (PH-001) - GHS 3200.00 | Warranty: 12 months | Storage: 256 GB
Jasmine Rice expired: yes
Granola Bar expired: no
Phone after 10% discount: SmartPhone (PH-001) - GHS 2880.00 | Warranty: 12 months | Storage: 256 GB
SmartPhone instanceof Product: yes
SmartPhone parent class: ElectronicItem
Attempt to override final getSku(): Cannot override final method Product::getSku()
```

`SmartPhone` can use `$this->name` because `name` is `protected`, which is accessible in subclasses. It cannot access `$this->sku` because `sku` is `private`; it can use the inherited public `getSku()` instead.

The attempted override is evaluated dynamically so the error can be caught and printed without preventing the main test program from running. PHP reports `Cannot override final method Product::getSku()` because `getSku()` is final; subclasses inherit it but cannot replace it.

The question says `getSummary()` is final on `Product`, but also requires `FoodItem`, `ElectronicItem`, and `SmartPhone` to extend/override summaries. Those requirements conflict: a final method cannot be overridden. This solution leaves `getSummary()` overridable to implement the explicitly requested subclass summaries, while keeping `getSku()` and `getPrice()` final.

## Question 3 — Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number: rejected (Phone number must be 10 digits starting with 0.)
```

`checkout()` accepts the `PaymentMethod` interface and calls `getName()` and `getFee()` on the object. Each payment class supplies its own implementation, so the same checkout code produces different names and fees without checking the object's concrete class. To add a gift voucher, implement `PaymentMethod` and define its name and fee behavior. `checkout()` does not need to change.

## Question 4 — Abstraction

### Output

```text
CSV report:
Student,DCIT 201,DCIT 202
Ama Mensah,82,76
Kojo Asante,74,88
Esi Boateng,91,69
Records: 3 | Generated on 2026-12-26

Markdown report:
# Lab Scores

| Student | DCIT 201 | DCIT 202 |
| --- | --- | --- |
| Ama Mensah | 82 | 76 |
| Kojo Asante | 74 | 88 |
| Esi Boateng | 91 | 69 |

Records: 3 | Generated on 2026-12-26
Saved CSV: [repository path]/q4-abstraction/output/lab-scores.csv
Saved Markdown: [repository path]/q4-abstraction/output/lab-scores.md
Abstract class instantiation: rejected (Cannot instantiate abstract class ReportExporter)
```

The real exported files are committed in `q4-abstraction/output/`.

`export()` is final because the shared sequence—derive columns, format the header, format every row, and append the footer—should stay consistent for all exporters. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need different representations. The interface specifies the public contract (`export()` and the extension); the abstract class shares state and the common export algorithm; the trait contributes the reusable timestamp helper without being a class in the inheritance chain.

## AI use

I used an AI tool to help draft and organize the PHP examples and README. I reviewed the generated work and am responsible for checking and submitting it.
