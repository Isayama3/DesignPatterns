<?php


namespace structural\Composite\DTOs\DataModelsDTO;


use structural\Composite\DTOs\DTOModel;

class AddressDTO implements DTOModel
{
    private string $streetNumber;
    private string $houseNumber;
    private string $zipCode;

    /**
     * AddressDTO constructor.
     * @param string $streetNumber
     * @param string $houseNumber
     * @param string $zipCode
     */
    public function __construct(string $streetNumber, string $houseNumber, string $zipCode)
    {
        $this->streetNumber = $streetNumber;
        $this->houseNumber = $houseNumber;
        $this->zipCode = $zipCode;
    }

    /**
     * @return string
     */
    public function getStreetNumber(): string
    {
        return $this->streetNumber;
    }

    /**
     * @return string
     */
    public function getHouseNumber(): string
    {
        return $this->houseNumber;
    }

    /**
     * @return string
     */
    public function getZipCode(): string
    {
        return $this->zipCode;
    }

    public function render(): array
    {
        return [
            'streetNumber'  =>  $this->getStreetNumber(),
            'houseNumber'   =>  $this->getHouseNumber(),
            'zipCode'  =>  $this->getZipCode()
        ];
    }
}