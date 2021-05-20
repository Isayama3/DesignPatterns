<?php


namespace structural\Facade\FileConverter\FileScanner\Audio;


use structural\Facade\FileConverter\FileScanner\FileScanner;

class MP3FileScanner extends FileScanner
{

    public function scan(): bool
    {
        return (bool) rand(0,1);
    }
}