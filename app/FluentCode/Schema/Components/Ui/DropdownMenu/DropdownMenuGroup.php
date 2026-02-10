<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuGroup extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuGroup";
    private string $from = "components/ui/dropdown-menu/DropdownMenuGroup.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
