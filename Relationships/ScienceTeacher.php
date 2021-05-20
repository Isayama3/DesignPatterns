<?php


namespace DesignPatterns\Relationships;
require_once __DIR__."/Teacher.php";


class ScienceTeacher extends Teacher
{

    public function assignAHomeWork(): string
    {
        return "Prepare a research on plants";
    }
}