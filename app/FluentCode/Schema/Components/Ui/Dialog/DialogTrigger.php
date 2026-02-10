<?php

namespace App\FluentCode\Schema\Components\Ui\Dialog;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DialogTrigger extends BaseComponent implements IsComponent
{
    private string $name = "DialogTrigger";
    private string $from = "components/ui/dialog/DialogTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
