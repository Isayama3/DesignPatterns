<?php


namespace creational\AbstractFactory\FormAbstractFactory\WebForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractButton;

class WebButton extends AbstractButton
{

    public function onClick(): void
    {
        echo "Button has been clicked\n";
    }

    public function render(): void
    {
        echo "Web Button";
    }
}