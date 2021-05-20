<?php


namespace structural\Facade\FileConverter\Normalizer\Video;


use structural\Facade\FileConverter\Normalizer\Normalizer;

class VideoNormalizer implements Normalizer
{

    public function normalize(string $fileName): void
    {
        echo "I am normalizing the video {$fileName} due to some data corruption";
    }
}