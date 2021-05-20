<?php
namespace structural\Adapter\SMSAdapter\Adaptors;


use structural\Adapter\SMSAdapter\Adaptors\ABCSMSManager\SMSManager;
use structural\Adapter\SMSAdapter\Messages\Message;
use structural\Adapter\SMSAdapter\SMSClient;
use structural\Adapter\SMSAdapter\SMSDeliveryStatus;

class ABCSMSClientAdaptor extends SMSClient
{

    private SMSManager $manager;

    public function __construct(array $messages = [])
    {
        parent::__construct($messages);
        $this->manager = new SMSManager();
    }

    public function filterNumbers(): bool
    {
        $this->messages = array_filter(
            $this->messages,
            fn (Message $message) => $this->manager->validatePhoneNumber($message->getNumber())
        );
        return !empty($this->messages);
    }

    public function send(): bool
    {
        $this->manager->send(
            array_map(function(Message $SMSmessage):array
            {
                return [
                    'number'=> $SMSmessage->getNumber(),
                    'text' => $SMSmessage->getMessage()
                ];
            }, $this->messages)
        );
        return $this->getDeliveryStatus() === SMSDeliveryStatus::SENT;
    }

    public function getDeliveryStatus(): string
    {
        return $this->manager->getDeliveryStatus() - 4;
    }
}