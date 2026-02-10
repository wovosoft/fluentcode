<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuRadioItem extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuRadioItem";
    private string $from = "components/ui/dropdown-menu/DropdownMenuRadioItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
