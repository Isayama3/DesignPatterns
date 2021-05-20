<?php


namespace DesignPatterns\Relationships\Printer;
require_once __DIR__."/Printer.php";


class PlainTextPrinter extends Printer
{
    public function printToScreen():string
    {
        return " Welcome to the school {$this->stringToBePrinted}";
    }
}