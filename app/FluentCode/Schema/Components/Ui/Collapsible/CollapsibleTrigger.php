<?php

namespace App\FluentCode\Schema\Components\Ui\Collapsible;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CollapsibleTrigger extends BaseComponent implements IsComponent
{
    private string $name = "CollapsibleTrigger";
    private string $from = "components/ui/collapsible/CollapsibleTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
