<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 3 - Polymorphism
 */

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

echo "=== Question 3: Polymorphism (Checkout Payment Methods) ===\n\n";

$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

echo "Checkout results for GHS 200.00:\n";
foreach ($methods as $method) {
    $result = checkout($method, $amount);
    echo $result . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n\n";

// Invalid phone number
echo "=== Error handling ===\n";
try {
    $bad = new MobileMoney(Network::Telecel, '12345');
    echo "Invalid phone accepted (should not happen)\n";
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: " . $e->getMessage() . "\n";
}

echo "\n=== End of Question 3 tests ===\n";
