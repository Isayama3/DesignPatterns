<?php


namespace creational\AbstractFactory\FormAbstractFactory\DesktopForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;

class DesktopTextInput extends AbstractTextInput
{

    function onChange(): void
    {
        echo "The value of the the {$this->getName()} was changed to {$this->getValue()}";
    }

    public function render(): void
    {
        echo "Desktop TextInput";
    }
}