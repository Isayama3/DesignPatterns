<?php


namespace behavioral\ChainOFResponsibility\Order\Handlers;
use behavioral\ChainOFResponsibility\Order\Exceptions\NoLoyaltyUserException;
use behavioral\ChainOFResponsibility\Order\Order;
use behavioral\ChainOFResponsibility\Order\Services\LoyaltyService\Application;
use Exception;

class LoyaltyHandler extends BaseHandler
{
    /**
     * @param Order $order
     * @throws NoLoyaltyUserException
     */
    public function handle(Order $order)
    {
        $loyaltyService = new Application();
        if ($loyaltyService->isUserLoyal($order->getUser()))
        {
            if ($this->getNextHandler() !== null)
            {
                $this->getNextHandler()->handle($order);
            }
        }
        else{
            throw new NoLoyaltyUserException();
        }
    }
}