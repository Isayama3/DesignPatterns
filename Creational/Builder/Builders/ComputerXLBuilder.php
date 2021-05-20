<?php
namespace creational\Builder\Builders;

use creational\Builder\Builder;
use creational\Builder\Computer\MotherBoard\MainParts\CPU;
use creational\Builder\Computer\MotherBoard\MainParts\RAM;
use creational\Builder\Computer\MotherBoard\MainParts\GPU;
use creational\Builder\Computer\MotherBoard\MainParts\Sockets;
use creational\Builder\Computer\MotherBoard\MainParts\NetworkCard;
use creational\Builder\Computer\MotherBoard\MainParts\Disk;
use creational\Builder\Computer\MotherBoard\Sockets\USB;
use creational\Builder\Computer\MotherBoard\Sockets\CType;
use creational\Builder\Computer\MotherBoard\MotherBoard;
use creational\Builder\Computer\KeyBoard;
use creational\Builder\Computer\Mouse;
use creational\Builder\Computer\Monitor;
use creational\Builder\Computer\CoolingSystem;
use creational\Builder\Computer\UPS;
use creational\Builder\Computer\Types\ComputerXL;
class ComputerXLBuilder extends Builder
{

    protected function buildMotherBoard(): \creational\Builder\Computer\MotherBoard\MotherBoard
    {
        $cpu = new CPU(2.8);
        $ram = new RAM(16);
        $gpu = new GPU(2);
        $sockets = new Sockets([
            new USB(2),
            new USB(3),
            new CType(true),
            new CType(true),
            new CType(true)
        ]);
        $networkCard = new NetworkCard(5);
        $disk = new Disk('SSD');

        return new MotherBoard(
            $cpu,$ram,$gpu,$sockets,$disk,$networkCard
        );
    }

    protected function buildKeyboard(): \creational\Builder\Computer\KeyBoard
    {
        return new KeyBoard(true);
    }

    protected function buildMouse(): \creational\Builder\Computer\Mouse
    {
        return new Mouse(true);
    }

    protected function buildMonitor(): \creational\Builder\Computer\Monitor
    {
        return new Monitor(1920);
    }

    protected function buildCoolingSystem(): \creational\Builder\Computer\CoolingSystem
    {
        return new CoolingSystem(30);
    }

    protected function buildUPS(): \creational\Builder\Computer\UPS
    {
        return new UPS(20);
    }

    public function getComputer(): \creational\Builder\Computer\Types\Computer
    {
        $computer = new ComputerXL();
        $computer->setKeyboard($this->buildKeyboard());
        $computer->setMonitor($this->buildMonitor());
        $computer->setCs($this->buildCoolingSystem());
        $computer->setMotherBoard($this->buildMotherBoard());
        $computer->setMouse($this->buildMouse());
        $computer->setUps($this->buildUPS());
        return $computer;
    }
}