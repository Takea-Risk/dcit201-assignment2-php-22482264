<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
