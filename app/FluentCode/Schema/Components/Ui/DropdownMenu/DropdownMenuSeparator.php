<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuSeparator extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuSeparator";
    private string $from = "components/ui/dropdown-menu/DropdownMenuSeparator.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
