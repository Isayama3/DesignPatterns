<?php


namespace structural\Facade\FileConverter\Compress\Types;


use structural\Facade\FileConverter\Compress\Compress;

class ZipCompress implements Compress
{

    public function compress(string $fileName): void
    {
        echo "File has been compressed to a zip file";
    }
}