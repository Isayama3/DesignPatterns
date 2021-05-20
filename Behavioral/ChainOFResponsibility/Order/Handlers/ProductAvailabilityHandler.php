<?php


namespace behavioral\ChainOFResponsibility\Order\Handlers;
use behavioral\ChainOFResponsibility\Order\Exceptions\NoProductAvailableException;
use behavioral\ChainOFResponsibility\Order\Order;
use behavioral\ChainOFResponsibility\Order\Product;
use behavioral\ChainOFResponsibility\Order\Services\ProductAvailabilityService\Application;
use Exception;

class ProductAvailabilityHandler extends BaseHandler
{
    /**
     * @param Order $order
     * @throws NoProductAvailableException
     */
    public function handle(Order $order)
    {
        $productAvailabilityService = new Application();
        if ($productAvailabilityService->isProductAvailable($order->getProduct()))
        {
            if ($this->getNextHandler() !== null)
            {
                $this->getNextHandler()->handle($order);
            }
        }
        else{
            throw new NoProductAvailableException();
        }
    }
}