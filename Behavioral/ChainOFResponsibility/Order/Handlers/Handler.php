<?php


namespace behavioral\ChainOFResponsibility\Order\Handlers;


use behavioral\ChainOFResponsibility\Order\Order;

interface Handler
{
    public function setNextHandler(Handler $handler);
    public function handle(Order $order);
}