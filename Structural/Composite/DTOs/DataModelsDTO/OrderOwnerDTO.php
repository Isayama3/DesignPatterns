<?php


namespace structural\Composite\DTOs\DataModelsDTO;


use structural\Composite\DTOs\DTOModel;

class OrderOwnerDTO implements DTOModel
{
    private string $name;
    private DTOModel $address;

    /**
     * OrderOwnerDTO constructor.
     * @param string $name
     * @param DTOModel $address
     */
    public function __construct(string $name, DTOModel $address)
    {
        $this->name = $name;
        $this->address = $address;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return DTOModel
     */
    public function getAddress(): DTOModel
    {
        return $this->address;
    }

    public function render():array
    {
        return [
            'name'      =>  $this->getName(),
            'address'   =>  $this->address->render()
        ];
    }
}