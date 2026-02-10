<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetHeader extends BaseComponent implements IsComponent
{
    private string $name = "SheetHeader";
    private string $from = "components/ui/sheet/SheetHeader.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
