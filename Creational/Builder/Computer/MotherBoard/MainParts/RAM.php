<?php

namespace creational\Builder\Computer\MotherBoard\MainParts;

class RAM
{
    private float $size;

    /**
     * CPU constructor.
     * @param float $size
     */
    public function __construct(float $size)
    {
        $this->size = $size;
    }

    /**
     * @return int
     */
    public function getSize(): int
    {
        return $this->size;
    }

    

}