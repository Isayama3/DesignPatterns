<?php


namespace DesignPatterns\Relationships;


class Student
{
    public string $name;
    private string $homeWork;
    private int $homeWorkScore = 20;

    /**
     * Student constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function assignATempTeacher(Teacher $teacher)
    {
        $this->homeWork = $teacher->assignAHomeWork();
    }

    public function doHomeWork()
    {
        $this->homeWorkScore = 60 ;
    }

    public function getHomeWorkScore()
    {
        return $this->homeWorkScore;
    }









}