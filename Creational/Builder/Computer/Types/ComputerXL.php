<?php


namespace creational\Builder\Computer\Types;


use creational\Builder\Computer\CoolingSystem;
use creational\Builder\Computer\UPS;

class ComputerXL extends Computer implements ICoolingSystem,IPower
{
    private CoolingSystem $cs;
    private UPS $ups;

    public function turnOn(): bool
    {
        // Do something and then
        return true;
    }

    public function turnOff(): bool
    {
        // Do something and then
        return true;
    }

    public function coolDown(int $temp): bool
    {
        // Do something to cool down to $temp
        return true;
    }

    public function backupPower(): bool
    {
        // Do something to resume after a power loss
        return true;
    }

    /**
     * @param CoolingSystem $cs
     */
    public function setCs(CoolingSystem $cs): void
    {
        $this->cs = $cs;
    }

    /**
     * @param UPS $ups
     */
    public function setUps(UPS $ups): void
    {
        $this->ups = $ups;
    }

    /**
     * @return CoolingSystem
     */
    public function getCs(): CoolingSystem
    {
        return $this->cs;
    }

    /**
     * @return UPS
     */
    public function getUps(): UPS
    {
        return $this->ups;
    }


}