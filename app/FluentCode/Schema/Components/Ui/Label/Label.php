<?php

namespace App\FluentCode\Schema\Components\Ui\Label;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Label extends BaseComponent implements IsComponent
{
    private string $name = "Label";
    private string $from = "components/ui/label/Label.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
