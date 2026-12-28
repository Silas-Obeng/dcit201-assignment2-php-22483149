<?php
// Name: Silas Obeng | Student ID: 22483149 | Question 2: Inheritance
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $price = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS {$price}";
    }

    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be from 0 to 100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
