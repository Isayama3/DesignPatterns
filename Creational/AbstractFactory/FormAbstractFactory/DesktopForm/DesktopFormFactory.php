<?php

namespace creational\AbstractFactory\FormAbstractFactory\DesktopForm;


use creational\AbstractFactory\FormAbstractFactory\AbstractButton;
use creational\AbstractFactory\FormAbstractFactory\AbstractFormFactory;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;
use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class DesktopFormFactory implements AbstractFormFactory
{

    public function createTextInput(): AbstractTextInput
    {
        return new DesktopTextInput('Desktop input','Enter ur Name','');
    }

    public function createTextArea(): AbstractTextArea
    {
        return new DesktopTextArea('Desktop Text Area','Enter ur message .....');
    }

    public function createButton(): AbstractButton
    {
        return new DesktopButton('');
    }

    public function createWindow(): AbstractWindow
    {
        return new DesktopWindow('20');
    }
}