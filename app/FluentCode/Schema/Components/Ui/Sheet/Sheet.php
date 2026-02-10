<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Sheet extends BaseComponent implements IsComponent
{
    private string $name = "Sheet";
    private string $from = "components/ui/sheet/Sheet.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
