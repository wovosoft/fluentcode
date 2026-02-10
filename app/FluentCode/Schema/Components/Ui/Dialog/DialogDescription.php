<?php

namespace App\FluentCode\Schema\Components\Ui\Dialog;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DialogDescription extends BaseComponent implements IsComponent
{
    private string $name = "DialogDescription";
    private string $from = "components/ui/dialog/DialogDescription.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
