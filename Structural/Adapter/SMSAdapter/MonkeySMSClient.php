<?php

namespace structural\Adapter\SMSAdapter;


use structural\Adapter\SMSAdapter\Messages\Message;

class MonkeySMSClient extends SMSClient
{

    public function filterNumbers(): bool
    {
        $this->messages = array_filter($this->messages, fn (Message $message) => $message->validateNumber());
        return !empty($this->messages);
    }

    public function send(): bool
    {
        if ($this->filterNumbers())
        {
            /** @var Message $message */
            foreach ($this->messages as $message)
            {
                $this->deliveryStatus = rand(1,4);
                echo "Message is being sent {$message->getMessage()}<br>";
            }
        }
        return $this->getDeliveryStatus() === SMSDeliveryStatus::SENT;


    }

    public function getDeliveryStatus(): string
    {
        return  $this->deliveryStatus;
    }
}