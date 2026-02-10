<?php

namespace App\FluentCode\Schema\Components\Ui\Alert;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class AlertDescription extends BaseComponent implements IsComponent
{
    private string $name = "AlertDescription";
    private string $from = "components/ui/alert/AlertDescription.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
