<?php


namespace structural\Proxy\RouterInterface\Clients;



class Application2 extends Application
{

    /**
     * Application1 constructor.
     * @param string $appName
     */
    public function __construct(string $appName = 'APP_2')
    {
        parent::__construct($appName);
    }

}