<?php


namespace behavioral\ChainOFResponsibility\Order\Handlers;
use behavioral\ChainOFResponsibility\Order\Order;
use behavioral\ChainOFResponsibility\Order\Services\OrderService\Application;
use Exception;

class OrderHandler extends BaseHandler
{
    /**
     * @param Order $order
     * @throws Exception
     */
    public function handle(Order $order)
    {
        $orderService = new Application();
        $orderService->addOrder($order);
        echo "The order of {$order->getUser()->getName()} contains {$order->getProduct()->getName()} and will be shipped by {$order->getShipmentDate()->format('Y-m-d')}\n";
    }
}