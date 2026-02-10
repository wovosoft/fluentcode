<?php

namespace App\FluentCode\Schema\Components;

class BaseComponent
{

    public static function make(): static
    {
        return new static();
    }
}
