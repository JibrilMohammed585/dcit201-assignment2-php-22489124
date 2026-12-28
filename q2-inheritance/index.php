<?php
// Name: Jibril Mohammed | ID: 22489124 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS "
            . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }
    public function getSku(): string
    {
        return "TEST";
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . ", warranty {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb}GB";
    }
}

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18, "FD-002", "2026-12-01");
$laptop = new ElectronicItem("HP Laptop", 6500, "EL-001", 12);
$phone = new SmartPhone("Galaxy A55", 3000, "PH-001", 24, 128);

foreach ([$rice, $milk, $laptop, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = "2026-12-28";
var_dump($rice->isExpired($today)); // false
var_dump($milk->isExpired($today)); // true

$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

var_dump($phone instanceof Product);        // true
echo get_parent_class($phone) . PHP_EOL;    // ElectronicItem
echo get_parent_class(ElectronicItem::class) . PHP_EOL; // Product