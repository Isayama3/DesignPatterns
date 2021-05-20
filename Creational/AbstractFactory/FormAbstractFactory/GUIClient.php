<?php


namespace creational\AbstractFactory\FormAbstractFactory;


class GUIClient
{
    private AbstractFormFactory $factory;

    /**
     * GUIClient constructor.
     * @param AbstractFormFactory $factory
     */
    public function __construct(AbstractFormFactory $factory)
    {
        $this->factory = $factory;
    }

    /**
     * @param AbstractFormFactory $factory
     */
    public function setFactory(AbstractFormFactory $factory)
    {
        $this->factory = $factory;
    }



    public function createForm():string
    {
        $window = $this->factory->createWindow();
        $window->addComponent($this->factory->createButton());
        $window->addComponent($this->factory->createTextArea());
        $window->addComponent($this->factory->createTextInput());
        return $window->render();
    }

}