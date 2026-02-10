<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetDescription extends BaseComponent implements IsComponent
{
    private string $name = "SheetDescription";
    private string $from = "components/ui/sheet/SheetDescription.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
