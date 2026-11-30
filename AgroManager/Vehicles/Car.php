<?php

declare(strict_types=1);

require_once __DIR__ . '/Vehicle.php';
require_once __DIR__ . '/Fuelable.php';

class Car extends Vehicle implements Fuelable
{
    private string $color;
    protected float $tankCapacity;
    protected float $fuel;
    protected bool $engineRunning = false;
    protected float $mileage = 0.0;
    protected float $engineTemperature = 20.0;
    protected float $consumptionPer100Km;

    public function __construct(string $color, float $tankCapacity, float $consumptionPer100Km)
    {
        if (trim($color) === '') {
            throw new InvalidArgumentException('Цвет не может быть пустым');
        }
        if ($tankCapacity <= 0.0 || $consumptionPer100Km <= 0.0 || !is_finite($tankCapacity) || !is_finite($consumptionPer100Km)) {
            throw new InvalidArgumentException('Ёмкость и расход должны быть положительными и конечными');
        }

        $this->color = trim($color);
        $this->tankCapacity = $tankCapacity;
        $this->fuel = $tankCapacity;
        $this->consumptionPer100Km = $consumptionPer100Km;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function startEngine(): string
    {
        if ($this->engineRunning) {
            return 'Двигатель уже запущен';
        }
        if ($this->fuel <= 0.0) {
            return 'Недостаточно топлива';
        }
        if ($this->engineTemperature >= 120.0) {
            return 'Двигатель перегрет';
        }

        $this->engineRunning = true;
        return 'Двигатель запущен';
    }

    public function stopEngine(): string
    {
        if (!$this->engineRunning) {
            return 'Двигатель уже заглушен';
        }

        $this->engineRunning = false;
        return 'Двигатель заглушен';
    }

    public function getFuelLevel(): float
    {
        return $this->fuel;
    }

    public function refuel(float $amount): void
    {
        if ($amount <= 0.0 || !is_finite($amount)) {
            throw new InvalidArgumentException('Количество топлива должно быть положительным и конечным');
        }
        if ($this->fuel + $amount > $this->tankCapacity) {
            throw new InvalidArgumentException('Количество топлива превышает ёмкость бака');
        }

        $this->fuel += $amount;
    }

    protected function consumptionFor(float $distance): float
    {
        return $distance * $this->consumptionPer100Km / 100.0;
    }

    public function drive(float $distance): string
    {
        if ($distance <= 0.0 || !is_finite($distance)) {
            throw new InvalidArgumentException('Расстояние должно быть положительным и конечным');
        }
        if (!$this->engineRunning) {
            return 'Сначала запустите двигатель';
        }

        $needed = $this->consumptionFor($distance);
        if ($needed > $this->fuel) {
            return 'Недостаточно топлива для поездки';
        }

        $this->fuel -= $needed;
        $this->mileage += $distance;
        $this->engineTemperature += $distance * 0.1;
        if ($this->fuel <= 0.0) {
            $this->engineRunning = false;
        }

        return sprintf('Проехали %.1f км, израсходовано %.2f л', $distance, $needed);
    }

    public function getMileage(): float
    {
        return $this->mileage;
    }

    public function getEngineTemperature(): float
    {
        return $this->engineTemperature;
    }

    public function coolDown(): void
    {
        if ($this->engineRunning) {
            throw new RuntimeException('Перед охлаждением заглушите двигатель');
        }

        $this->engineTemperature = max(20.0, $this->engineTemperature - 20.0);
    }
}
