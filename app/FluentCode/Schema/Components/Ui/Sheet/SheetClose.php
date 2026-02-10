<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetClose extends BaseComponent implements IsComponent
{
    private string $name = "SheetClose";
    private string $from = "components/ui/sheet/SheetClose.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
