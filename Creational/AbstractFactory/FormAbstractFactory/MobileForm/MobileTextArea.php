<?php


namespace creational\AbstractFactory\FormAbstractFactory\MobileForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;

class MobileTextArea extends AbstractTextArea
{

    function onResize(): void
    {
        echo "The text area {$this->getName()} has been resized\n";
    }

    public function render(): void
    {
        echo "Mobile TextArea";
    }
}