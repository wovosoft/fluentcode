<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuRadioGroup extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuRadioGroup";
    private string $from = "components/ui/dropdown-menu/DropdownMenuRadioGroup.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
