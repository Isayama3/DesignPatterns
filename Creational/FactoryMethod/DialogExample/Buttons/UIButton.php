<?php


namespace creational\FactoryMethod\DialogExample\Buttons;


class UIButton extends Button
{
    public function click(): void
    {
        // A punch of commands to be executed
    }

    public function show(): string
    {
        return '<UIButton props="{Click Me}"></UIButton>';
    }
}