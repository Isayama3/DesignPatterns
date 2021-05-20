<?php


namespace structural\Proxy\RouterInterface;


use structural\Proxy\RouterInterface\RoutingComponent\ConnectionManager;
use structural\Proxy\RouterInterface\RoutingComponent\Firewall;
use structural\Proxy\RouterInterface\RoutingComponent\Route;
use structural\Proxy\RouterInterface\RoutingComponent\RoutingTable;

class RouterFactory
{
    /**
     * @return RouterInterface
     */
    public static function createRouter(): RouterInterface
    {
        $routes =[
            new Route('https://www.google.com','152.223.22.1'),
            new Route('https://www.abc.com','152.222.22.1'),
            new Route('https://www.xyz.com','152.221.22.1'),
        ];

        $table = new RoutingTable($routes);
        $firewall = new Firewall();
        $connectionManager = new ConnectionManager();

        return new Router($connectionManager,$table,$firewall);
    }


}