<?php


namespace structural\Composite\DTOs\DataModelsDTO;

use DateTime;
use structural\Composite\DTOs\DTOModel;

class OrderDTO implements DTOModel
{
    private DTOModel $owner;
    private DateTime $createdAt;
    private float $price;
    private int $quantity;

    /**
     * OrderDTO constructor.
     * @param DTOModel $owner
     * @param DateTime $createdAt
     * @param float $price
     * @param int $quantity
     */
    public function __construct(DTOModel $owner, DateTime $createdAt, float $price, int $quantity)
    {
        $this->owner = $owner;
        $this->createdAt = $createdAt;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    /**
     * @return DTOModel
     */
    public function getOwner(): DTOModel
    {
        return $this->owner;
    }

    /**
     * @return DateTime
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    /**
     * @return float
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function render():array
    {
        return [
            'owner'     =>$this->owner->render(),
            'createdAt' =>$this->createdAt->format('Y-m-d'),
            'price'     =>$this->getPrice(),
            'quantity'  =>$this->getQuantity()
        ];
    }

}