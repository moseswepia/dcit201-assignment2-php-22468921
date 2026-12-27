<?php
declare(strict_types=1);
// Aberiyele Moses Wepia | Student ID: 22468921 | Question 3

enum Network: string { case MTN = 'MTN'; case Telecel = 'Telecel'; case AirtelTigo = 'AirtelTigo'; }

interface PaymentMethod { public function getName(): string; public function getFee(float $amount): float; }

final class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
    }
    public function getName(): string { return $this->network->value . ' Mobile Money (' . $this->phone . ')'; }
    public function getFee(float $amount): float { return $amount * 0.01; }
}

final class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}
    public function getName(): string { return 'Card ending ' . substr($this->cardNumber, -4); }
    public function getFee(float $amount): float { return $amount * 0.025; }
}

final class CashPayment implements PaymentMethod
{
    public function getName(): string { return 'Cash'; }
    public function getFee(float $amount): float { return 0.0; }
}

final class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return 'Bank Transfer (' . $this->bankName . ')'; }
    public function getFee(float $amount): float { return 3.50; }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f', $amount, $method->getName(), $fee, $amount + $fee);
}

$payments = [new MobileMoney(Network::MTN, '0241234567'), new CardPayment('4111111111111234'), new CashPayment(), new BankTransfer('GCB Bank')];
$feeTotal = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $feeTotal += $payment->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($feeTotal, 2) . "\n";
try { new MobileMoney(Network::MTN, '241234567'); }
catch (InvalidArgumentException $error) { echo 'Invalid mobile money number: rejected (' . $error->getMessage() . ")\n"; }
