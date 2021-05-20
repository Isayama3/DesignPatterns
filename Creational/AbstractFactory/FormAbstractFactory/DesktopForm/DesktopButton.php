<?php


namespace creational\AbstractFactory\FormAbstractFactory\DesktopForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractButton;

class DesktopButton extends AbstractButton
{

    public function onClick(): void
    {
        echo "Button has been clicked\n";
    }

    public function render(): void
    {
        echo "Desktop Button";
    }
}