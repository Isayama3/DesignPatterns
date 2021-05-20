<?php


namespace creational\Prototype\Employee\Privileges\Types;


class ServerRoomPrivilege implements PrivilegesTypeInterface
{

    public function enable(): bool
    {
        return true;
    }

    public function disable(): bool
    {
        return true;
    }
}