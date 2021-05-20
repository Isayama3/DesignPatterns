<?php


namespace structural\Proxy\RouterInterface\RoutingComponent;


class Firewall
{
    public function isValidPacket(string $packet):bool
    {
        return !preg_match('/__BAD__/i',$packet);
    }
}