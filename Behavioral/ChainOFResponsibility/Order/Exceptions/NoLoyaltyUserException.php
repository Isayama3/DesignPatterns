<?php


namespace behavioral\ChainOFResponsibility\Order\Exceptions;


use Throwable;

class NoLoyaltyUserException extends \Exception
{
    public function __construct($message = "Sorry dont have required points to place order", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}