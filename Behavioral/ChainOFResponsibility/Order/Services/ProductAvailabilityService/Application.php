<?php


namespace behavioral\ChainOFResponsibility\Order\Services\ProductAvailabilityService;


use behavioral\ChainOFResponsibility\Order\Product;

class Application
{
    private array $productAvailability=[
      'PRD-1'=>10,
      'PRD-2'=>73,
      'PRD-3'=>0,
    ];

    public function isProductAvailable(Product $product):bool
    {
        return $this->productAvailability[$product->getId()] > 0;
    }
}