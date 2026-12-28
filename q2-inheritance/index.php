<?php
// Name: Silas Obeng | Student ID: 22483149 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 150.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800.00, 'PH-001', 24, 128);

echo "Summaries" . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
echo PHP_EOL . "Expiry check on $today" . PHP_EOL;
foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()}: $status" . PHP_EOL;
}

echo PHP_EOL . "10% discount on the phone" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo "New price: GHS " . number_format($phone->getPrice(), 2) . PHP_EOL;

echo PHP_EOL . "Is a SmartPhone a Product?" . PHP_EOL;
echo "instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class($kettle) . PHP_EOL;

echo PHP_EOL . "Cases that should fail" . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}" . PHP_EOL;
}

try {
    new FoodItem('Bread', 10.00, 'FD-003', '30/12/2026');
} catch (InvalidArgumentException $e) {
    echo "Bad date: {$e->getMessage()}" . PHP_EOL;
}
