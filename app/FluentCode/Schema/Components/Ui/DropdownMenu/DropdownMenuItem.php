<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuItem extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuItem";
    private string $from = "components/ui/dropdown-menu/DropdownMenuItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
