<?php

namespace App\FluentCode\Schema\Components\Ui\Checkbox;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Checkbox extends BaseComponent implements IsComponent
{
    private string $name = "Checkbox";
    private string $from = "components/ui/checkbox/Checkbox.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
