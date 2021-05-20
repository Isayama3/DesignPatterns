<?php
namespace DesignPatterns\Relationships\Printer;

abstract class Printer
{
    protected string $stringToBePrinted;

    public function setStringToBePrinted(string $stringToBePrinted)
    {
        $this->stringToBePrinted = $stringToBePrinted;
    }
    abstract public function printToScreen():string;
    // abstract method means that when the parent class has a named method, but need its child class(es) to fill out the tasks.
}