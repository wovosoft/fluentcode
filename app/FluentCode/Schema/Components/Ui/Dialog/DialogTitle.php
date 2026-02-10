<?php

namespace App\FluentCode\Schema\Components\Ui\Dialog;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DialogTitle extends BaseComponent implements IsComponent
{
    private string $name = "DialogTitle";
    private string $from = "components/ui/dialog/DialogTitle.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
