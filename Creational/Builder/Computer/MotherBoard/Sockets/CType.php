<?php
namespace creational\Builder\Computer\MotherBoard\Sockets;


class CType
{
    private bool $withVideoTransfer;

    /**
     * USB constructor.
     * @param bool $withVideoTransfer
     */
    public function __construct(bool $withVideoTransfer)
    {
        $this->withVideoTransfer = $withVideoTransfer;
    }

    /**
     * @return bool
     */
    public function getType(): bool
    {
        return $this->withVideoTransfer;
    }



}