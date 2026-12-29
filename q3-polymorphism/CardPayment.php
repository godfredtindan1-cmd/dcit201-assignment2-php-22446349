<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 3 - Polymorphism
 */

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return 'Card ending in ' . $last4;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025; // 2.5%
    }
}
