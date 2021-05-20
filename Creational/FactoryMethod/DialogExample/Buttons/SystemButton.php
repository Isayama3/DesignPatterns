<?php


namespace creational\FactoryMethod\DialogExample\Buttons;


class SystemButton extends Button
{

    public function click(): void
    {
        // A punch of commands to be executed
    }

    public function show(): string
    {
        return '# Click Me #';
    }
}