<?php


namespace structural\Facade\FileConverter\Converter;


interface Converter
{
    public function convert(string $fileName,$fromType,$toType):void;
}