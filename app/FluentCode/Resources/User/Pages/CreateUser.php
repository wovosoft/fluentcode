<?php

namespace App\FluentCode\Resources\User\Pages;

use App\FluentCode\Schema\Screens\Page;
use App\Models\User;

class CreateUser extends Page
{
    protected string $model = 'User::class';

    public function getSchema(): array
    {
        return [
            // Add your components here
        ];
    }

    public function save(): mixed
    {
        // Implement save logic
        return null;
    }
}
