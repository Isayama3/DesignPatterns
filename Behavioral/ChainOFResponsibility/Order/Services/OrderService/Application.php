<?php


namespace behavioral\ChainOFResponsibility\Order\Services\OrderService;



use behavioral\ChainOFResponsibility\Order\Order;

class Application
{
    private array $orders=[ ];

    public function addOrder(Order $order)
    {
        array_push($this->orders,$order);

    }
}