<?php


namespace creational\AbstractFactory\FormAbstractFactory\DesktopForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;

class DesktopTextArea extends AbstractTextArea
{

    function onResize(): void
    {
        echo "The text area {$this->getName()} has been resized\n";
    }

    public function render(): void
    {
        echo "Desktop TextArea";
    }
}