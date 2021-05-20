<?php

namespace creational\Builder\Computer;

class KeyBoard
{
    private bool $utfSupport;

    /**
     * Monitor constructor.
     * @param bool $utfSupport
     */
    public function __construct(bool $utfSupport)
    {
        $this->utfSupport = $utfSupport;
    }

    /**
     * @return bool
     */
    public function isUtfSupport(): bool
    {
        return $this->utfSupport;
    }



    


}