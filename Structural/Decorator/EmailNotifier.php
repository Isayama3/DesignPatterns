<?php


namespace structural\Decorator;


class EmailNotifier implements Notifier
{
    private string $email;

    /**
     * EmailNotifier constructor.
     * @param string $email
     */
    public function __construct(string $email)
    {
        $this->email = $email;
    }

    /**
     * @return string
     */

    public function notify()
    {
        echo "Sending email to: {$this->email}\n";
        echo "Ur latest operation was executed successfully\n";
    }
}