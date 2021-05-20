<?php


namespace creational\AbstractFactory\FormAbstractFactory\MobileForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class MobileWindow extends AbstractWindow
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