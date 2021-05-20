<?php


namespace DesignPatterns\Relationships\Composition;


class Room
{
    private string $color;
    private string $size;

    /**
     * Room constructor.
     * @param string $color
     * @param string $size
     */
    public function __construct(string $color, string $size)
    {
        $this->color = $color;
        $this->size = $size;
    }



}