<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 2 - Inheritance
 */

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Question 2: Inheritance (Campus Shop Products) ===\n\n";

// Two food items
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-015', '2025-12-01'); // expired relative to a later date

// Electronic item
$laptop = new ElectronicItem('HP Pavilion Laptop', 4500.00, 'EL-220', 24);

// Smartphone
$phone = new SmartPhone('Samsung Galaxy A54', 3200.00, 'EL-SP-09', 12, 128);

echo "Product Summaries:\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Check expiry
$today = '2026-12-28';
echo "Expiry checks (today = $today):\n";
echo "Jasmine Rice expired? " . ($rice->isExpired($today) ? 'YES' : 'NO') . "\n";
echo "Fresh Milk expired? " . ($milk->isExpired($today) ? 'YES' : 'NO') . "\n\n";

// Apply discount to phone
echo "Applying 15% discount to smartphone...\n";
$phone->applyDiscount(15);
echo "After discount: " . $phone->getSummary() . "\n\n";

// instanceof and get_parent_class
echo "Type checks:\n";
echo "SmartPhone instanceof Product? " . ($phone instanceof Product ? 'YES' : 'NO') . "\n";
echo "SmartPhone instanceof ElectronicItem? " . ($phone instanceof ElectronicItem ? 'YES' : 'NO') . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class($laptop) . "\n";

echo "\n=== End of Question 2 tests ===\n";
