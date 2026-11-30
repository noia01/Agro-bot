<?php

declare(strict_types=1);

require_once __DIR__ . '/Car.php';

class ElectricCar extends Car
{
    private float $batteryCapacity;
    private float $charge;

    public function __construct(string $color, float $batteryCapacity, float $consumptionPer100Km)
    {
        parent::__construct($color, $batteryCapacity, $consumptionPer100Km);
        $this->batteryCapacity = $batteryCapacity;
        $this->charge = $batteryCapacity;
    }

    public function startEngine(): string
    {
        if ($this->engineRunning) {
            return 'Электродвигатель уже запущен';
        }
        if ($this->charge <= 0.0) {
            return 'Батарея разряжена';
        }
        if ($this->engineTemperature >= 120.0) {
            return 'Электродвигатель перегрет';
        }
        $this->engineRunning = true;
        return 'Электродвигатель запущен';
    }

    public function charge(float $amount): void
    {
        if ($amount <= 0.0 || !is_finite($amount) || $this->charge + $amount > $this->batteryCapacity) {
            throw new InvalidArgumentException('Некорректное количество энергии для зарядки');
        }
        $this->charge += $amount;
    }

    public function getChargeLevel(): float
    {
        return $this->charge;
    }

    // Унаследованный контракт Fuelable отражает уровень энергии в батарее.
    public function refuel(float $amount): void
    {
        $this->charge($amount);
    }

    public function getFuelLevel(): float
    {
        return $this->charge;
    }

    public function drive(float $distance): string
    {
        if ($distance <= 0.0 || !is_finite($distance)) {
            throw new InvalidArgumentException('Расстояние должно быть положительным и конечным');
        }
        if (!$this->engineRunning) {
            return 'Сначала запустите электродвигатель';
        }
        $needed = $this->consumptionFor($distance);
        if ($needed > $this->charge) {
            return 'Недостаточно заряда для поездки';
        }
        $this->charge -= $needed;
        $this->mileage += $distance;
        $this->engineTemperature += $distance * 0.1;
        if ($this->charge <= 0.0) {
            $this->engineRunning = false;
        }
        return sprintf('Проехали %.1f км, израсходовано %.2f кВт·ч', $distance, $needed);
    }
}
