<?php

declare(strict_types=1);

interface Fuelable
{
    public function refuel(float $amount): void;

    public function getFuelLevel(): float;
}
