<?php

namespace creational\AbstractFactory\FormAbstractFactory\MobileForm;


use creational\AbstractFactory\FormAbstractFactory\AbstractButton;
use creational\AbstractFactory\FormAbstractFactory\AbstractFormFactory;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextArea;
use creational\AbstractFactory\FormAbstractFactory\AbstractTextInput;
use creational\AbstractFactory\FormAbstractFactory\AbstractWindow;

class MobileFormFactory implements AbstractFormFactory
{

    public function createTextInput(): AbstractTextInput
    {
        return new MobileTextInput('Mobile input','Enter ur Name','');
    }

    public function createTextArea(): AbstractTextArea
    {
        return new MobileTextArea('Mobile Text Area','Enter ur message .....');
    }

    public function createButton(): AbstractButton
    {
        return new MobileButton('');
    }

    public function createWindow(): AbstractWindow
    {
        return new MobileWindow('20');
    }
}