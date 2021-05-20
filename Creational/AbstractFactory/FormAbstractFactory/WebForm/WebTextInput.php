<?php


namespace creational\AbstractFactory\FormAbstractFactory\WebForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;

class WebTextInput extends AbstractTextInput
{

    function onChange(): void
    {
        echo "The value of the the {$this->getName()} was changed to {$this->getValue()}";
    }

    public function render(): void
    {
        echo "Web TextInput";
    }
}