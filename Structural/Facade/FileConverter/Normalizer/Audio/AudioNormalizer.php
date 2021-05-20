<?php


namespace structural\Facade\FileConverter\Normalizer\Audio;


use structural\Facade\FileConverter\Normalizer\Normalizer;

class AudioNormalizer implements Normalizer
{

    public function normalize(string $fileName): void
    {
        echo "I am normalizing the file {$fileName} due to some data corruption";
    }
}