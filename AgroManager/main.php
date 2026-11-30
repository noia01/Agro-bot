<?php

require_once __DIR__ . '/Biologicals/Biological.php';
require_once __DIR__ . '/Physicals/Equipments/Tractor.php';
require_once __DIR__ . '/Vehicles/Truck.php';
require_once __DIR__ . '/Vehicles/SportCar.php';
require_once __DIR__ . '/Vehicles/ElectricCar.php';

$plant = new class('plant-1', 'Пшеница') extends Biological {
    protected function handleDeath(): void
    {
        echo "Растение {$this->getName()} погибло.\n";
    }
};

$tractor = new Tractor('tractor-1', 'Трактор', 3500.0);

echo "Биологический объект: {$plant->getName()}, здоровье: {$plant->getHealth()}\n";
$plant->changeHealth(-25.0);
echo "Здоровье после изменения: {$plant->getHealth()}\n";
echo "Физический объект: {$tractor->getName()}, вес: {$tractor->getWeight()} кг\n";
$tractor->powerOn();
$tractor->work(12.5);
echo "Трактор работает: " . ($tractor->isPowered() ? 'да' : 'нет') . ", износ: {$tractor->wear}%\n";
$tractor->powerOff();

echo "\n=== Практика: автомобили ===\n";

$car = new Car('Белый', 50.0, 7.0);
$truck = new Truck('Синий', 100.0, 20.0, 1000.0);
$sportCar = new SportCar('Красный', 60.0, 12.0, 250.0);
$electricCar = new ElectricCar('Зелёный', 80.0, 16.0);

$truck->loadCargo(500.0);
foreach ([$car, $truck, $sportCar, $electricCar] as $vehicle) {
    echo "\n" . get_class($vehicle) . " ({$vehicle->getColor()}):\n";
    echo $vehicle->startEngine() . "\n";
    if ($vehicle instanceof SportCar) {
        $vehicle->engageNitro();
        $vehicle->accelerate(150.0);
        echo "Скорость: {$vehicle->getCurrentSpeed()} км/ч\n";
    }
    echo $vehicle->drive(25.0) . "\n";
    echo $vehicle->stopEngine() . "\n";
    if ($vehicle instanceof ElectricCar) {
        $vehicle->charge(2.0);
        echo "Заряд: {$vehicle->getChargeLevel()} кВт·ч\n";
    } else {
        $vehicle->refuel(1.0);
        echo "Топливо: {$vehicle->getFuelLevel()} л\n";
    }
    $vehicle->coolDown();
    echo "Пробег: {$vehicle->getMileage()} км; температура: {$vehicle->getEngineTemperature()} °C\n";
    if ($vehicle instanceof Truck) {
        $vehicle->unloadCargo(200.0);
        echo "Груз: {$vehicle->getCurrentCargo()} кг\n";
    }
}

// Демонстрация обработки недопустимых входных данных.
try {
    $truck->loadCargo(1000.0);
} catch (InvalidArgumentException $exception) {
    echo "Ожидаемая ошибка: {$exception->getMessage()}\n";
}
