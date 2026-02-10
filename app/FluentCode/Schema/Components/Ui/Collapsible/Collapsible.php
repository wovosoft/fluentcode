<?php

namespace App\FluentCode\Schema\Components\Ui\Collapsible;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Collapsible extends BaseComponent implements IsComponent
{
    private string $name = "Collapsible";
    private string $from = "components/ui/collapsible/Collapsible.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
