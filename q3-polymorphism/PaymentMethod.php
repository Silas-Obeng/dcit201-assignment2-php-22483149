<?php
// Name: Silas Obeng | Student ID: 22483149 | Question 3: Polymorphism
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
