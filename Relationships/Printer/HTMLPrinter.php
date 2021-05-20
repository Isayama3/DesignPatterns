<?php


namespace DesignPatterns\Relationships\Printer;
require_once __DIR__."/Printer.php";

class HTMLPrinter extends Printer
{
    public function printToScreen():string
    {
        return "<h1> Welcome to the school {$this->stringToBePrinted} </h1>";
    }
}