<?php


namespace creational\FactoryMethod\DialogExample\Dialogs;

use creational\FactoryMethod\DialogExample\Buttons\Button;
use creational\FactoryMethod\DialogExample\Buttons\SystemButton;

class SystemDialog extends Dialog
{
    public function createdButton(): Button
    {
        return new SystemButton();
    }
}