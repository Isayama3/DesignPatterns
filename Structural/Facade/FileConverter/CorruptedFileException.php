<?php


namespace structural\Facade\FileConverter;
use Exception;

class CorruptedFileException extends \Exception
{


    /**
     * CorruptedFileException constructor.
     */
    public function __construct()
    {
        parent::__construct('this file is corrupted and cannot be converted');
    }
}