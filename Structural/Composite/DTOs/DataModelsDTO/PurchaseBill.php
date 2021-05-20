<?php


namespace structural\Composite\DTOs\DataModelsDTO;


use structural\Composite\DTOs\DTOModel;

class PurchaseBill implements DTOModel
{
    /**
     * @var DTOModel[]
     */
    private array $orders;

    /**
     * PurchaseBill constructor.
     * @param array|DTOModel[] $orders
     */
    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function addOrder(DTOModel $order)
    {
        array_push($this->orders,$order);
    }

    public function __toString()
    {
        return json_encode($this->render(),JSON_PRETTY_PRINT);
    }

    public function render(): array
    {
        return [
            'orders'    =>  array_map(fn(DTOModel $order)=> $order->render() , $this->orders)
            //The array_map() function sends each value of an array to a user-made function, and returns an array with new values, given by the user-made function.
        ];
    }
}