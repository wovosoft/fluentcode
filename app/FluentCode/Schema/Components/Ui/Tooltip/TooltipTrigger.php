<?php

namespace App\FluentCode\Schema\Components\Ui\Tooltip;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class TooltipTrigger extends BaseComponent implements IsComponent
{
    private string $name = "TooltipTrigger";
    private string $from = "components/ui/tooltip/TooltipTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
