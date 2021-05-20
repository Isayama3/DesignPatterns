<?php

namespace creational\AbstractFactory\FormAbstractFactory\WebForm;



use creational\AbstractFactory\FormAbstractFactory\AbstractButton;
use creational\AbstractFactory\FormAbstractFactory\AbstractFormFactory;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;
use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class WebFormFactory implements AbstractFormFactory
{

    public function createTextInput(): AbstractTextInput
    {
        return new WebTextInput('web input','Enter ur Name','');
    }

    public function createTextArea(): AbstractTextArea
    {
        return new WebTextArea('Web Text Area','Enter ur message .....');
    }

    public function createButton(): AbstractButton
    {
        return new WebButton('');
    }

    public function createWindow(): AbstractWindow
    {
        return new WebWindow('20');
    }
}