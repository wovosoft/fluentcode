<?php

namespace App\FluentCode\Schema\Components\Ui\Tooltip;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class TooltipProvider extends BaseComponent implements IsComponent
{
    private string $name = "TooltipProvider";
    private string $from = "components/ui/tooltip/TooltipProvider.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
