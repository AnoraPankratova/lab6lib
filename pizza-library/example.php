<?php

require_once 'vendor/autoload.php';

use Pizza\NewYorkPizzaStore;

$store = new NewYorkPizzaStore();

echo "=== Заказ пиццы в Нью-Йорк стиле ===\n\n";

$store->orderPizza('pepperoni');
echo "\n";
$store->orderPizza('margherita');
echo "\n";
$store->orderPizza('veggie');
echo "\n";
$store->orderPizza('unknown');
