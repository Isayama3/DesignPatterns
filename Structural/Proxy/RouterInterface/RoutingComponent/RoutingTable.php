<?php


namespace structural\Proxy\RouterInterface\RoutingComponent;


class RoutingTable
{
    /** @var Route[] */
    private array $routes;

    /**
     * RoutingTable constructor.
     * @param array|Route[] $routes
     */
    public function __construct($routes)
    {
        $this->routes = $routes;
    }

    public function mapUrlToIPAddress(string $url): ?Route   // Return null or Route
    {
        foreach ($this->routes as $route)
        {
            if ($route->getUrl() === $url)
            {
                return $route;
            }
            return null;
        }
    }

}