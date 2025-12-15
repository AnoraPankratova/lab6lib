<?php

namespace Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Пепперони';
        $this->sauce = 'Томатный';
        $this->toppings = ['Пепперони', 'Моцарелла', 'Чеснок'];
    }
}
