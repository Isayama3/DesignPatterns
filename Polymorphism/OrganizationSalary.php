<?php


namespace polymorphism;



class OrganizationSalary extends Salary
{
    protected float $organizationTax;

    /**
     * Salary constructor.
     * @param float $salary
     * @param float $tax
     * @param int $overTime
     * @param int $absent
     * @param float $absentRate
     * @param float $overTimeRate
     * @param float $organizationTax
     */
    public function __construct(float $salary, float $tax, int $overTime, int $absent, float $absentRate, float $overTimeRate,float $organizationTax)
    {
        parent::__construct($salary,$tax,$overTime,$absent,$absentRate,$overTimeRate);
        $this->organizationTax = $organizationTax;
    }

    public function calculateSalary():float
    {
        return $this->salary - ($this->salary*$this->tax) - ($this->salary*$this->organizationTax);
    }


}