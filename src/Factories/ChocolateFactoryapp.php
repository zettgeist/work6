<?php

namespace ChocolateFactoryApp\Factories;

use ChocolateFactoryLib\ChocolateFactory;
use ChocolateFactoryLib\Snack;
use ChocolateFactoryApp\Snacks\SnackBar;
use ChocolateFactoryApp\Snacks\SnackCube;
use ChocolateFactoryApp\Snacks\SnackSlice;

class ChocolateFactoryapp extends ChocolateFactory
{
    protected function createSnack(string $type): Snack
    {
        return match (strtolower($type)) {
            'bar'   => new SnackBar('Snack Bar', 'Молочный шоколад', ['Орехи', 'Карамель']),
            'cube'  => new SnackCube('Snack Cube', 'Темный шоколад', ['Изюм']),
            'slice' => new SnackSlice('Snack Slice', 'Белый шоколад', ['Кокос', 'Кранч']),
            default => throw new \InvalidArgumentException("Неизвестный тип снека: $type"),
        };
    }
}