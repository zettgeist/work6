<?php

namespace ChocolateFactoryApp\Snacks;

use ChocolateFactoryLib\Snack;

class SnackBar extends Snack
{
    public function cut(): void
    {
        echo "Нарезаем шоколадку плитками.\n";
    }
}