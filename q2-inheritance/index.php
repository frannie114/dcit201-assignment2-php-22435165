<?php
// Name: Wilson Francisca Naa Ayorkor
//  Student ID: 22435165 
//  Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-12-31');
$milk = new FoodItem('Fresh Milk 1L', 18, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";
echo "New price: {$phone->getPrice()}\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "Parent of $class is $parent\n";
    $class = $parent;
}
