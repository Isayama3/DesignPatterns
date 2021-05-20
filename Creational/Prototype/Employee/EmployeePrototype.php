<?php
namespace creational\Prototype\Employee;

use creational\Prototype\Employee\Privileges\Privileges;
use creational\Prototype\Employee\Privileges\Types\ServerRoomPrivilege;
use creational\Prototype\Employee\Privileges\Types\WebProjectPrivilege;
use creational\Prototype\Employee\Prototype;

class EmployeePrototype implements Prototype
{
    private ProfileData $profileData;
    private Salary $salary;
    private Privileges $privileges;

    /**
     * EmployeePrototype constructor.
     * @param ProfileData $profileData
     * @param Salary $salary
     * @param Privileges $privileges
     */
    public function __construct(ProfileData $profileData, Salary $salary, Privileges $privileges)
    {
        $this->profileData = $profileData;
        $this->salary = $salary;
        $this->privileges = $privileges;
    }

    /**
     * @return ProfileData
     */
    public function getProfileData(): ProfileData
    {
        return $this->profileData;
    }

    /**
     * @return Salary
     */
    public function getSalary(): Salary
    {
        return $this->salary;
    }

    /**
     * @return Privileges
     */
    public function getPrivileges(): Privileges
    {
        return $this->privileges;
    }


    public function __clone()
    {
        $this->privileges->clearPrivileges();
        $this->privileges->addPrivileges(new WebProjectPrivilege());
        $this->privileges->addPrivileges(new ServerRoomPrivilege());

        $this->salary->setTax(.1);
        $this->salary->setSalary(1500);
        $this->salary->setMedicalInsurance(200);

        $this->profileData->setAddress(null);
        $this->profileData->setAge(20);
        $this->profileData->setMobileNumber(0);
        $this->profileData->setTelephoneNumber(0);
        $this->profileData->setSlackAccount('slack.account');
        $this->profileData->setName('Default name');

        return $this;


    }
}