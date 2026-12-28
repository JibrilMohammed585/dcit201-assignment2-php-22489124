# DCIT 201 Assignment 2 (PHP OOP)

Name: Jibril Mohammed
Student ID: 22489124
Repository: https://github.com/JibrilMohammed585/dcit201-assignment2-php-22489124

## How to run (PHP 8.1+)
    php q1-encapsulation/index.php
    php q2-inheritance/index.php
    php q3-polymorphism/index.php
    php q4-abstraction/index.php

## Question 1
```
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 67.17
DCIT 201: A
MATH 223: B
STAT 221: F
UGRC 210: N/A
Name cannot be empty
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```
private vs readonly:Private limits who can access; readonly stops changes after it's set. $studentId is public readonly so anyone can read it but nobody can change it. $scores is private so it can only change through addScore(), which checks each score.

## Question 2
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-12-01
HP Laptop (EL-001) - GHS 6,500.00, warranty 12 months
Galaxy A55 (PH-001) - GHS 3,000.00, warranty 24 months, 128GB
bool(false)
bool(true)
Galaxy A55 (PH-001) - GHS 2,700.00, warranty 24 months, 128GB
bool(true)
ElectronicItem
Product
```
$name vs $sku: $name is protected, so child classes can use it; $sku is private to Product.

getSku() error and explanation:Fatal error: Cannot override final method Product::getSku()
This happens because getSku() is final, so FoodItem can't override it.

## Question 3
```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number: 12345
```
How checkout() works, and adding a gift voucher:Each object runs its own getName() and getFee(). A voucher needs only a new class; checkout() stays the same.

## Question 4
```
ID,Name,Score
10000001,Ama,85
10000002,Kofi,72
10000003,Esi,64
Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.csv
# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama | 85 |
| 10000002 | Kofi | 72 |
| 10000003 | Esi | 64 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.md
Cannot instantiate abstract class ReportExporter
```
Why export() is final and the format methods abstract:Final fixes the export steps; abstract methods make each format supply its own. 

Interface vs abstract class vs trait:Interface = the contract, abstract class = shared steps, trait = reusable timestamp.

## AI use statement
I used Claude (an AI tool) to write the code and README answer ideas, explain them and fix errors. I ran and tested the code myself.
