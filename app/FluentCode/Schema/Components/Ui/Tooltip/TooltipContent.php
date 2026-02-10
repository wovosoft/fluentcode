<?php

namespace App\FluentCode\Schema\Components\Ui\Tooltip;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class TooltipContent extends BaseComponent implements IsComponent
{
    private string $name = "TooltipContent";
    private string $from = "components/ui/tooltip/TooltipContent.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
