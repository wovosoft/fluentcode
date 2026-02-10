<?php

namespace App\FluentCode\Resources\Hi;

use App\FluentCode\Interfaces\Resource;
use App\Models\User;

class Hi implements Resource
{
    /** @var string */
    protected string $model = User::class;
    protected string $title = 'Hi';
    protected string $description = 'Manage Hi';
    protected string $icon = 'heroicon-o-document-text';
    protected string $navigationUrl = '/hi';
    protected string $navigationGroup = 'Resources';
    protected int $navigationSort = 0;

    public static function table(): array
    {
        return [
            // Define table columns here
            // Example:
            // 'id' => ['label' => 'ID', 'sortable' => true],
            // 'name' => ['label' => 'Name', 'sortable' => true],
            // 'created_at' => ['label' => 'Created', 'sortable' => true],
        ];
    }

    public static function form(): array
    {
        return [
            // Define form fields here using Components
            // Example:
            // Input::make()->name('name')->label('Name'),
            // Textarea::make()->name('description')->label('Description'),
        ];
    }

    public static function infoList(): array
    {
        return [
            // Define info list items here
            // Example:
            // ['label' => 'ID', 'value' => 'id'],
            // ['label' => 'Name', 'value' => 'name'],
            // ['label' => 'Created', 'value' => 'created_at'],
        ];
    }
}
