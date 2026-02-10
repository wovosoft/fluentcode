<?php

namespace App\FluentCode\Schema\Components\Ui\Alert;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class AlertTitle extends BaseComponent implements IsComponent
{
    private string $name = "AlertTitle";
    private string $from = "components/ui/alert/AlertTitle.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
