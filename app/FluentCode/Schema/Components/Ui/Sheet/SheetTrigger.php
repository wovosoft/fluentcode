<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetTrigger extends BaseComponent implements IsComponent
{
    private string $name = "SheetTrigger";
    private string $from = "components/ui/sheet/SheetTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
