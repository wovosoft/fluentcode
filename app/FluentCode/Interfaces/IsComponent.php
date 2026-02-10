<?php

namespace App\FluentCode\Interfaces;

interface IsComponent
{
    public static function make(): static;

    public function toArray(): array;
}
