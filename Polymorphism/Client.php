<?php

namespace polymorphism;
class Client
{
    protected string $source;
    protected int $timeout;

    /**
     * Client constructor.
     * @param string $source
     * @param int $timeout
     */
    public function __construct(string $source, int $timeout)
    {
        $this->source = $source;
        $this->timeout = $timeout;
    }

    public function connect() :string
    {
        return "i am connected to " . $this->source;
    }

    public function call( string $url) :string
    {
        return "I have fetched this data for u Data";
    }

    public function terminate() : bool
    {
        return true;
    }


}