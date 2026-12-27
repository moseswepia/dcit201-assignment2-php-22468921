<?php
declare(strict_types=1);
// Aberiyele Moses Wepia | Student ID: 22468921 | Question 2

class Product
{
    public function __construct(protected string $name, protected float $price, private string $sku) {}
    final public function getSku(): string { return $this->sku; }
    final public function getPrice(): float { return $this->price; }
    // Kept overridable so each subclass can append its required details.
    public function getSummary(): string { return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price); }
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) throw new InvalidArgumentException('Discount must be between 0 and 100.');
        $this->price *= (1 - $percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        if (!DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate)) throw new InvalidArgumentException('Expiry date must use Y-m-d.');
        parent::__construct($name, $price, $sku);
    }
    public function isExpired(string $today): bool { return $this->expiryDate < $today; }
    public function getSummary(): string { return parent::getSummary() . ' | Expires: ' . $this->expiryDate; }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) { parent::__construct($name, $price, $sku); }
    public function getSummary(): string { return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months'; }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
    public function getSummary(): string { return parent::getSummary() . ' | Storage: ' . $this->storageGb . ' GB'; }
}

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2024-12-31');
$freshFood = new FoodItem('Granola Bar', 8.50, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('Laptop', 4500.00, 'EL-010', 24);
$phone = new SmartPhone('SmartPhone', 3200.00, 'PH-001', 12, 256);
foreach ([$expiredFood, $freshFood, $laptop, $phone] as $item) echo $item->getSummary() . "\n";
echo 'Jasmine Rice expired: ' . ($expiredFood->isExpired('2026-01-01') ? 'yes' : 'no') . "\n";
echo 'Granola Bar expired: ' . ($freshFood->isExpired('2026-01-01') ? 'yes' : 'no') . "\n";
$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone parent class: ' . get_parent_class($phone) . "\n";
try {
    eval('class InvalidFoodItem extends FoodItem { public function getSku(): string { return "OVERRIDE"; } }');
} catch (Throwable $error) {
    echo 'Attempt to override final getSku(): ' . $error->getMessage() . "\n";
}
