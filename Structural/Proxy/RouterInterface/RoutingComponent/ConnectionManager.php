<?php


namespace structural\Proxy\RouterInterface\RoutingComponent;


class ConnectionManager
{
    public function connectTo(string $ipAddress)
    {
        echo "Connection to {$ipAddress}\n";

    }
    public function terminate()
    {
        echo "Disconnecting\n";
    }
}