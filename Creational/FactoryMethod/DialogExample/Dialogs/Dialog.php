<?php
namespace creational\FactoryMethod\DialogExample\Dialogs;

use creational\FactoryMethod\DialogExample\Buttons\Button;

abstract class Dialog
{
    abstract public function createdButton() :Button;  // Factory Method

    public function renderDialog():string
    {
        $button = $this->createdButton();
        return "
        #################
        {$button->show()}
        #################
        ";
    }

}