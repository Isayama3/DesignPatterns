<?php


namespace creational\AbstractFactory\FormAbstractFactory\WebForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;

class WebTextArea extends AbstractTextArea
{

    function onResize(): void
    {
        echo "The text area {$this->getName()} has been resized\n";
    }

    public function render(): void
    {
        echo "Web TextArea";
    }
}