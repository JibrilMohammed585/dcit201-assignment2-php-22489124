# DCIT 201 Assignment 2 (PHP OOP)

Name: Jibril Mohammed
Student ID: 22489124
Repository: https://github.com/JibrilMohammed585/DCIT201-assignment2-php-22489124.git

## How to run (PHP 8.1+)
    php q1-encapsulation/index.php
    php q2-inheritance/index.php
    php q3-polymorphism/index.php
    php q4-abstraction/index.php

## Question 1
```

```
private vs readonly:Private limits who can access; readonly stops changes after it's set. $studentId is public readonly so anyone can read it but nobody can change it. $scores is private so it can only change through addScore(), which checks each score.

## Question 2
```

```
$name vs $sku: $name is protected, so child classes can use it; $sku is private to Product.

getSku() error and explanation:Fatal error: Cannot override final method Product::getSku()
This happens because getSku() is final, so FoodItem can't override it.

## Question 3
```

```
How checkout() works, and adding a gift voucher:Each object runs its own getName() and getFee(). A voucher needs only a new class; checkout() stays the same.

## Question 4
```

```
Why export() is final and the format methods abstract:Final fixes the export steps; abstract methods make each format supply its own. 

Interface vs abstract class vs trait:Interface = the contract, abstract class = shared steps, trait = reusable timestamp.

## AI use statement
AI was used to help understand PHP concepts, fix errors, and improve the code. All final code was reviewed and tested by me.