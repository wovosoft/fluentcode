<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenu extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenu";
    private string $from = "components/ui/dropdown-menu/DropdownMenu.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
