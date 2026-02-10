<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetOverlay extends BaseComponent implements IsComponent
{
    private string $name = "SheetOverlay";
    private string $from = "components/ui/sheet/SheetOverlay.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
