<?php


namespace behavioral\ChainOFResponsibility\Order\Exceptions;


use Throwable;

class NoShipmentAvailableException extends \Exception
{
    public function __construct($message = "Sorry ,we dont ship at this time", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}