<?php

declare(strict_types=1);

require_once __DIR__ . '/Car.php';

class Truck extends Car
{
    private float $cargoCapacity;
    private float $currentCargo = 0.0;

    public function __construct(string $color, float $tankCapacity, float $consumptionPer100Km, float $cargoCapacity)
    {
        parent::__construct($color, $tankCapacity, $consumptionPer100Km);
        if ($cargoCapacity <= 0.0 || !is_finite($cargoCapacity)) {
            throw new InvalidArgumentException('Грузоподъёмность должна быть положительной и конечной');
        }
        $this->cargoCapacity = $cargoCapacity;
    }

    public function loadCargo(float $weight): void
    {
        if ($weight <= 0.0 || !is_finite($weight)) {
            throw new InvalidArgumentException('Вес груза должен быть положительным и конечным');
        }
        if ($this->currentCargo + $weight > $this->cargoCapacity) {
            throw new InvalidArgumentException('Превышена грузоподъёмность');
        }
        $this->currentCargo += $weight;
    }

    public function unloadCargo(float $weight): void
    {
        if ($weight <= 0.0 || !is_finite($weight) || $weight > $this->currentCargo) {
            throw new InvalidArgumentException('Некорректный вес выгружаемого груза');
        }
        $this->currentCargo -= $weight;
    }

    public function getCurrentCargo(): float
    {
        return $this->currentCargo;
    }

    protected function consumptionFor(float $distance): float
    {
        return parent::consumptionFor($distance) * ($this->currentCargo > 0.0 ? 1.2 : 1.0);
    }
}
