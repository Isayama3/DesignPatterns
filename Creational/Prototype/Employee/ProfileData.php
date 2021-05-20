<?php


namespace creational\Prototype\Employee;


class ProfileData
{
    private string $name = 'Employee Name';
    private int $age;
    private ?Address $address;
    private string $telephoneNumber;
    private string $MobileNumber;
    private string $slackAccount;

    /**
     * ProfileData constructor.
     * @param string $name
     * @param int $age
     * @param Address/null $address
     * @param $telephoneNumber
     * @param $MobileNumber
     * @param $slackAccount
     */
    public function __construct(string $name, int $age, ?Address $address, $telephoneNumber, $MobileNumber, $slackAccount)
    {
        $this->name = $name;
        $this->age = $age;
        $this->address = $address;
        $this->telephoneNumber = $telephoneNumber;
        $this->MobileNumber = $MobileNumber;
        $this->slackAccount = $slackAccount;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return int
     */
    public function getAge(): int
    {
        return $this->age;
    }

    /**
     * @param int $age
     */
    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    /**
     * @return Address
     */
    public function getAddress(): Address
    {
        return $this->address;
    }

    /**
     * @param Address/null $address
     */
    public function setAddress(?Address $address): void
    {
        $this->address = $address;
    }

    /**
     * @return string
     */
    public function getTelephoneNumber(): string
    {
        return $this->telephoneNumber;
    }

    /**
     * @param string $telephoneNumber
     */
    public function setTelephoneNumber(string $telephoneNumber): void
    {
        $this->telephoneNumber = $telephoneNumber;
    }

    /**
     * @return string
     */
    public function getMobileNumber(): string
    {
        return $this->MobileNumber;
    }

    /**
     * @param string $MobileNumber
     */
    public function setMobileNumber(string $MobileNumber): void
    {
        $this->MobileNumber = $MobileNumber;
    }

    /**
     * @return string
     */
    public function getSlackAccount(): string
    {
        return $this->slackAccount;
    }

    /**
     * @param string $slackAccount
     */
    public function setSlackAccount(string $slackAccount): void
    {
        $this->slackAccount = $slackAccount;
    }




}