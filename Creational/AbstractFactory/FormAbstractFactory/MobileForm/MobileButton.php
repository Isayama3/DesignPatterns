<?php


namespace creational\AbstractFactory\FormAbstractFactory\MobileForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractButton;

class MobileButton extends AbstractButton
{

    public function onClick(): void
    {
        echo "Button has been clicked\n";
    }

    public function render(): void
    {
        echo "Mobile Button";
    }
}