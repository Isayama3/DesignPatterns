<?php


namespace structural\Facade\FileConverter\Converter\Video;


use structural\Facade\FileConverter\Converter\Converter;

class VideoConverter implements Converter
{


    public function convert(string $fileName, $fromType, $toType): void
    {
        echo "I am converting the file {$fileName} from {$fromType} to {$toType}";
    }
}