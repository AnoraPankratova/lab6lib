<?php

namespace Pizza;

class NewYorkPizzaStore extends PizzaStore
{
    protected function createPizza(string $type): ?Pizza
    {
        return match ($type) {
            'margherita' => new MargheritaPizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => null
        };
    }
}
