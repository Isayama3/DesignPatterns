<?php


namespace creational\FactoryMethod\DialogExample\Buttons;


class WebButton extends Button
{
    public function click(): void
    {
        // A punch of commands to be executed
    }

    public function show(): string
    {
        return '<div><button>Click ME</button></div>';
    }
}