<?php


namespace polymorphism;


class Salary
{
    protected float $salary;
    protected float $tax;
    protected int $overTime;
    protected int $absent;
    protected float $absentRate;
    protected float $overTimeRate;

    /**
     * Salary constructor.
     * @param float $salary
     * @param float $tax
     * @param int $overTime
     * @param int $absent
     * @param float $absentRate
     * @param float $overTimeRate
     */
    public function __construct(float $salary, float $tax, int $overTime, int $absent, float $absentRate, float $overTimeRate)
    {
        $this->salary = $salary;
        $this->tax = $tax;
        $this->overTime = $overTime;
        $this->absent = $absent;
        $this->absentRate = $absentRate;
        $this->overTimeRate = $overTimeRate;
    }

    public function calculateSalary():float
    {
        return $this->salary - ($this->salary*$this->tax);
    }



}