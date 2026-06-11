<?php

namespace ChocolateFactoryApp\Snacks;

use ChocolateFactoryLib\Snack;

class SnackCube extends Snack
{
    public function cut(): void
    {
        echo "Режем шоколад кубиками.\n";
    }
}