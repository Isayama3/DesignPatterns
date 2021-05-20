<?php


namespace creational\AbstractFactory\FormAbstractFactory\MobileForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;

class MobileTextInput extends AbstractTextInput
{

    function onChange(): void
    {
        echo "The value of the the {$this->getName()} was changed to {$this->getValue()}";
    }

    public function render(): void
    {
        echo "Mobile TextInput";
    }
}