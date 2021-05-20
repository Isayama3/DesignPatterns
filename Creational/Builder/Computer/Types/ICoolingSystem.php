<?php

namespace creational\Builder\Computer\Types;

interface ICoolingSystem
{
    public function coolDown(int $temp): bool;
}