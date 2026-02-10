<?php

namespace App\FluentCode\Schema\Components\Ui\Collapsible;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CollapsibleContent extends BaseComponent implements IsComponent
{
    private string $name = "CollapsibleContent";
    private string $from = "components/ui/collapsible/CollapsibleContent.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
