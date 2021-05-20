<?php


namespace structural\Facade\FileConverter\Converter\Audio;


use structural\Facade\FileConverter\Converter\Converter;

class AudioConverter implements Converter
{


    public function convert(string $fileName, $fromType, $toType): void
    {
        echo "I am converting the file {$fileName} from {$fromType} to {$toType}";
    }
}