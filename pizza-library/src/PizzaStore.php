<?php

namespace Pizza;

abstract class PizzaStore
{
    public function orderPizza(string $type): void
    {
        $pizza = $this->createPizza($type);

        if ($pizza === null) {
            echo "Извините, пицца типа '$type' не доступна.\n";
            return;
        }

        $pizza->prepare();
        $pizza->cut();
    }

    abstract protected function createPizza(string $type): ?Pizza;
}
