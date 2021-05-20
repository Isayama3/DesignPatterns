<?php
namespace creational\Builder;


use creational\Builder\Computer\CoolingSystem;
use creational\Builder\Computer\KeyBoard;
use creational\Builder\Computer\Monitor;
use creational\Builder\Computer\Mouse;
use creational\Builder\Computer\Types\Computer;
use creational\Builder\Computer\MotherBoard\MotherBoard;
use creational\Builder\Computer\UPS;

abstract class Builder
{
    protected Computer $computer;

    abstract protected function buildMotherBoard() :MotherBoard ;
    abstract protected function buildKeyboard() :KeyBoard ;
    abstract protected function buildMouse() :Mouse ;
    abstract protected function buildMonitor() :Monitor ;
    abstract protected function buildCoolingSystem() :CoolingSystem ;
    abstract protected function buildUPS() :UPS ;
    abstract public function getComputer() :Computer ;


}