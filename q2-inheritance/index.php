<?php
// Name: ISABELLA NAA DEDEI GODSON-AMAMOO
//  Student ID: 22488850

declare(strict_types=1);

require __DIR__ . '/products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-22';   // fixed so the output is always the same
echo "\nChecked on $today\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount:\n{$phone->getSummary()}\n";
echo 'Price: GHS ' . number_format($phone->getPrice(), 2) . "\n\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}\n\n";
}

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
