<?php


namespace creational\AbstractFactory\FormAbstractFactory\WebForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class WebWindow extends AbstractWindow
{

    function onClose(): void
    {
        echo "Thank u for ur feedback.\n";
    }

    function onResize(): void
    {
        echo "Window has been resized to {$this->getSize()}.\n";
    }
}