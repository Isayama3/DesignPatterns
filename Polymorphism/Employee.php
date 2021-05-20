<?php


namespace polymorphism;


class Employee
{
    private string $name;
    private string $address;
    private int $age;
    private Salary $salary;

    /**
     * Employee constructor.
     * @param string $name
     * @param string $address
     * @param int $age
     * @param Salary $salary
     */
    public function __construct(string $name, string $address, int $age, Salary $salary)
    {
        $this->name = $name;
        $this->address = $address;
        $this->age = $age;
        $this->salary = $salary;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @return int
     */
    public function getAge(): int
    {
        return $this->age;
    }

    /**
     * @return Salary
     */
    public function getSalary(): Salary
    {
        return $this->salary;
    }



}