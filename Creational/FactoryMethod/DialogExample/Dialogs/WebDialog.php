<?php


namespace creational\FactoryMethod\DialogExample\Dialogs;

use creational\FactoryMethod\DialogExample\Buttons\Button;
use creational\FactoryMethod\DialogExample\Buttons\SystemButton;
use creational\FactoryMethod\DialogExample\Buttons\WebButton;

class WebDialog extends Dialog
{
    public function createdButton(): Button
    {
        return new WebButton();
    }
}