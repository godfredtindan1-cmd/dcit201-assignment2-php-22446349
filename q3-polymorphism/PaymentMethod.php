<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
