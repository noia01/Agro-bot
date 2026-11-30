<?php

declare(strict_types=1);

require_once __DIR__ . '/Car.php';

class SportCar extends Car
{
    private float $maxSpeed;
    private float $currentSpeed = 0.0;
    private bool $nitroActive = false;

    public function __construct(string $color, float $tankCapacity, float $consumptionPer100Km, float $maxSpeed)
    {
        parent::__construct($color, $tankCapacity, $consumptionPer100Km);
        if ($maxSpeed <= 0.0 || !is_finite($maxSpeed)) {
            throw new InvalidArgumentException('Максимальная скорость должна быть положительной и конечной');
        }
        $this->maxSpeed = $maxSpeed;
    }

    public function engageNitro(): void
    {
        if (!$this->engineRunning || $this->nitroActive) {
            throw new RuntimeException('Для включения нитро нужен запущенный двигатель и выключенное нитро');
        }
        $this->nitroActive = true;
        $this->currentSpeed = min($this->maxSpeed, $this->currentSpeed + 50.0);
    }

    public function disengageNitro(): void
    {
        $this->nitroActive = false;
    }

    public function accelerate(float $speed): void
    {
        if ($speed <= 0.0 || !is_finite($speed)) {
            throw new InvalidArgumentException('Скорость должна быть положительной и конечной');
        }
        if (!$this->engineRunning) {
            throw new RuntimeException('Сначала запустите двигатель');
        }
        $limit = $this->nitroActive ? $this->maxSpeed : min($this->maxSpeed, 100.0);
        $this->currentSpeed = min($speed, $limit);
    }

    public function getCurrentSpeed(): float
    {
        return $this->currentSpeed;
    }

    public function stopEngine(): string
    {
        $this->currentSpeed = 0.0;
        $this->nitroActive = false;
        return parent::stopEngine();
    }

    protected function consumptionFor(float $distance): float
    {
        return parent::consumptionFor($distance) * ($this->currentSpeed > 100.0 ? 1.3 : 1.0);
    }
}
