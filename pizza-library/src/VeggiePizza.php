<?php

namespace Pizza;

class VeggiePizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Овощная';
        $this->sauce = 'Сырный';
        $this->toppings = ['Перец', 'Грибы', 'Лук', 'Оливки'];
    }
}
