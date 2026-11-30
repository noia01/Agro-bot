<?php

declare(strict_types=1);

abstract class Vehicle
{
    abstract public function startEngine(): string;

    abstract public function stopEngine(): string;
}
