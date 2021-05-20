<?php

namespace creational\Builder\Computer\Types;

use creational\Builder\Computer\KeyBoard;
use creational\Builder\Computer\Monitor;
use creational\Builder\Computer\Mouse;
use creational\Builder\Computer\MotherBoard\MotherBoard;

abstract class Computer
{
    protected MotherBoard $motherBoard;
    protected KeyBoard $keyboard;
    protected Mouse $mouse;
    protected Monitor $monitor;

    abstract public function turnOn(): bool;
    abstract public function turnOff(): bool;

    public function dashboard(): string
    {
        return '';
    }

    /**
     * @param MotherBoard $motherBoard
     */
    public function setMotherBoard(MotherBoard $motherBoard): void
    {
        $this->motherBoard = $motherBoard;
    }

    /**
     * @param KeyBoard $keyboard
     */
    public function setKeyboard(KeyBoard $keyboard): void
    {
        $this->keyboard = $keyboard;
    }

    /**
     * @param Mouse $mouse
     */
    public function setMouse(Mouse $mouse): void
    {
        $this->mouse = $mouse;
    }

    /**
     * @param Monitor $monitor
     */
    public function setMonitor(Monitor $monitor): void
    {
        $this->monitor = $monitor;
    }




}