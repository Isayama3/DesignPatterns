<?php

namespace creational\Prototype\Employee\Privileges;

use creational\Prototype\Employee\Privileges\Types\PrivilegesTypeInterface;

class Privileges
{
    private array $privileges;

    /**
     * Privileges constructor.
     * @param array $privileges
     */
    public function __construct(array $privileges)
    {
        $this->privileges = $privileges;
    }

    public function addPrivileges(PrivilegesTypeInterface $privilege)
    {
        array_push($this->privileges,$privilege);
    }

    public function clearPrivileges()
    {
        $this->privileges = [];
    }

}