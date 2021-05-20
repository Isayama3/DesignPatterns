<?php


namespace structural\Decorator\Decorators;


use structural\Decorator\Notifier;
use structural\Decorator\NotifierDecorator;

class WhatsAppNotifierDecorator extends NotifierDecorator
{
    protected string $phoneNumber;

    /**
     * SMSNotifierDecorator constructor.
     * @param Notifier $notifier
     * @param string $phoneNumber
     */
    public function __construct(Notifier $notifier , string $phoneNumber)
    {
        parent::__construct($notifier);
        $this->phoneNumber = $phoneNumber;
    }


    public function notify()
    {
        parent::notify();
        echo "<br>";
        $this->sendWhatAppMessage();
    }

    public function sendWhatAppMessage()
    {
        echo "Sending Message to {$this->phoneNumber}\n";
        echo "Ur latest operation was executed successfully\n";
    }
}