<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: ' . number_format($phone->getPrice(), 2) . PHP_EOL;

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class($kettle) . PHP_EOL;
