<?php

namespace Pizza;

class MargheritaPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Маргарита';
        $this->sauce = 'Томатный';
        $this->toppings = ['Моцарелла', 'Базилик', 'Оливковое масло'];
    }
}
