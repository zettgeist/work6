<?php

require __DIR__ . '/../vendor/autoload.php';

use ChocolateFactoryApp\Factories\ChocolateFactoryApp;

$factory = new ChocolateFactoryApp();
$factory->orderSnack('bar');
$factory->orderSnack('kyb');
$factory->orderSnack('slice');   