<?php
// Name: Wilson Francisca Naa Ayorkor
//  Student ID: 22435165 
//  Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->warrantyMonths} months warranty";
    }
}
