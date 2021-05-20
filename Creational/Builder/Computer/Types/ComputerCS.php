<?php


namespace creational\Builder\Computer\Types;


use creational\Builder\Computer\CoolingSystem;

class ComputerCS extends Computer implements ICoolingSystem
{
    private CoolingSystem $cs;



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

    /**
     * @param CoolingSystem $cs
     */
    public function setCs(CoolingSystem $cs): void
    {
        $this->cs = $cs;
    }

    /**
     * @return CoolingSystem
     */
    public function getCs(): CoolingSystem
    {
        return $this->cs;
    }


}