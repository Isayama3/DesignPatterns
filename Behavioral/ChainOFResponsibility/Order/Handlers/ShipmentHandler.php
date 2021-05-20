<?php


namespace behavioral\ChainOFResponsibility\Order\Handlers;
use behavioral\ChainOFResponsibility\Order\Exceptions\NoShipmentAvailableException;
use behavioral\ChainOFResponsibility\Order\Order;
use behavioral\ChainOFResponsibility\Order\Product;
use behavioral\ChainOFResponsibility\Order\Services\ShipmentAvailabilityService\Application;
use Exception;

class ShipmentHandler extends BaseHandler
{
    /**
     * @param Order $order
     * @throws NoShipmentAvailableException
     */
    public function handle(Order $order)
    {
        $shipmentAvailabilityService = new Application();
        if ($shipmentAvailabilityService->hasShipmentTruckAvailable($order))
        {
            if ($this->getNextHandler() !== null)
            {
                $this->getNextHandler()->handle($order);
            }
        }
        else{
            throw new NoShipmentAvailableException();
        }
    }
}