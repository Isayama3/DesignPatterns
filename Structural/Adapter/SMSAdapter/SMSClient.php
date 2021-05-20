<?php
namespace structural\Adapter\SMSAdapter;

use structural\Adapter\SMSAdapter\Messages\Message;

abstract class SMSClient
{
    protected array $messages;

    protected string $deliveryStatus;

    /**
     * SMSClient constructor.
     * @param array $messages
     */
    public function __construct(array $messages=[])
    {
        $this->messages = $messages;
    }

    public function addMessage(Message $message)
    {
        array_push($this->messages, $message);
    }

    abstract public function filterNumbers(): bool;
    abstract public function send(): bool;
    abstract public function getDeliveryStatus(): string;
}