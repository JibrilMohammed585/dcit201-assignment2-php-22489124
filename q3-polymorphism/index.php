<?php
// Name: Jibril Mohammed | ID: 22489124 | Question 3
declare(strict_types=1);

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException("Invalid mobile money number: $phone");
        }
    }
    public function getName(): string { return "{$this->network->value} Mobile Money"; }
    public function getFee(float $amount): float { return $amount * 0.01; }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}
    public function getName(): string { return "Card ending " . substr($this->cardNumber, -4); }
    public function getFee(float $amount): float { return $amount * 0.025; }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string { return "Cash"; }
    public function getFee(float $amount): float { return 0; }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return "Bank Transfer ({$this->bankName})"; }
    public function getFee(float $amount): float { return 3.50; }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($amount + $fee, 2);
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111111"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}
echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}