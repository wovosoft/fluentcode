<?php

namespace App\FluentCode\Schema\Components\Ui\Tooltip;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Tooltip extends BaseComponent implements IsComponent
{
    private string $name = "Tooltip";
    private string $from = "components/ui/tooltip/Tooltip.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
