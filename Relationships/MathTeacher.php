<?php


namespace DesignPatterns\Relationships;
require_once __DIR__."/Teacher.php";


class MathTeacher extends Teacher
{

    public function assignAHomeWork(): string
    {
        return "Calculate the sum of 10 and 12";
    }
}