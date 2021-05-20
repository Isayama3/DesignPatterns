<?php


namespace structural\Facade\FileConverter\Normalizer;


interface Normalizer
{
    public function normalize(string $fileName):void;
}