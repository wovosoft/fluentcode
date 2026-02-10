<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuSubTrigger extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuSubTrigger";
    private string $from = "components/ui/dropdown-menu/DropdownMenuSubTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
