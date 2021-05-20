<?php


namespace creational\AbstractFactory\FormAbstractFactory\DesktopForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class DesktopWindow extends AbstractWindow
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