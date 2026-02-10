<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuSub extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuSub";
    private string $from = "components/ui/dropdown-menu/DropdownMenuSub.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
