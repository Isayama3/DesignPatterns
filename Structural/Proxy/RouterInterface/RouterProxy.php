<?php


namespace structural\Proxy\RouterInterface;


use structural\Proxy\RouterInterface\Clients\Application;
use structural\Proxy\RouterInterface\RoutingComponent\ConnectionManager;
use structural\Proxy\RouterInterface\RoutingComponent\Firewall;
use structural\Proxy\RouterInterface\RoutingComponent\RoutingTable;

class RouterProxy implements RouterInterface
{
    /**
     * @var RouterInterface
     */

    private RouterInterface $router;
    private Application $app;
    private array $accessControlList;

    /**
     * RouterProxy constructor.
     * @param RouterInterface $router
     * @param array $accessControlList
     * @param Application $app
     */
    public function __construct(RouterInterface $router,array $accessControlList , Application $app)
    {
        $this->router = $router;
        $this->app = $app;
        $this->accessControlList = $accessControlList;
    }

    public function resolve(string $url): bool
    {
        if ($this->isAllowedApplication())
        {
            return $this->router->resolve($url);
        }else{
            echo "This app can not use the router\n";
        }
        return false;
    }

    public function stream()
    {
        if ($this->isAllowedApplication())
        {
            $this->router->stream();
        }else{
            echo "This app can not use the router\n";
        }
        return false;
    }

    private function isAllowedApplication(): bool
    {
        return in_array($this->app->getAppName(),$this->accessControlList);
    }

}