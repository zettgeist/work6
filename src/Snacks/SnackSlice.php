<?php

namespace ChocolateFactoryApp\Snacks;

use ChocolateFactoryLib\Snack;

class SnackSlice extends Snack
{
    public function cut(): void
    {
        echo "Режем шоколад дольками.\n";
    }
}