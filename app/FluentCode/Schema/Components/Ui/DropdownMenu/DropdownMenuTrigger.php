<?php

namespace App\FluentCode\Schema\Components\Ui\DropdownMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DropdownMenuTrigger extends BaseComponent implements IsComponent
{
    private string $name = "DropdownMenuTrigger";
    private string $from = "components/ui/dropdown-menu/DropdownMenuTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
