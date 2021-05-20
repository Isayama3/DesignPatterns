<?php

namespace creational\AbstractFactory\FormAbstractFactory;
interface AbstractFormFactory
{
    public function createTextInput():AbstractTextInput;  // ده ليه شكل وخصائص معينه معين لما بتكلم عن الويب و شكل وخصائص معينه لما اتكلم عن الموبايل وهكذا
    public function createTextArea():AbstractTextArea;
    public function createButton():AbstractButton;
    public function createWindow():AbstractWindow;
}