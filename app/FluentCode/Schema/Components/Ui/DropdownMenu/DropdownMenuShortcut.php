<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuShortcut extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuShortcut";
    private string $from = "components/ui/dropdown-menu/DropdownMenuShortcut.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
