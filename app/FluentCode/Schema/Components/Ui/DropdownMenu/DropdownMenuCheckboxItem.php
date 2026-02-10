<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuCheckboxItem extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuCheckboxItem";
    private string $from = "components/ui/dropdown-menu/DropdownMenuCheckboxItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
