<?php


namespace creational\AbstractFactory\FormAbstractFactory;


abstract class AbstractWindow
{
    protected array $components;
    protected string $size;

    /**
     * AbstractWindow constructor.
     * @param array $components
     * @param string $size
     */
    public function __construct(array $components, string $size)
    {
        $this->components = $components;
        $this->size = $size;
    }

    /**
     * @return string
     */
    public function getSize(): string
    {
        return $this->size;
    }

    /**
     * @param string $size
     */
    public function setSize(string $size): void
    {
        $this->size = $size;
    }

    public function addComponent(Renderable $components)
    {
        $this->components[] = $components;
    }

    public function render():string
    {
        $renderedComponent = implode("\n",array_map(fn (Renderable $element)=>$element->render(),$this->components)); // بياخد كل component يعمله render
       return "Welcome to our GUI form\n{$renderedComponent}";
    }
    abstract function onClose():void ;
    abstract function onResize():void ;


}