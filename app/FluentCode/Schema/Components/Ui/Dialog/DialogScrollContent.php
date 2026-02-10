<?php

namespace App\FluentCode\Schema\Components\Ui\Dialog;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DialogScrollContent extends BaseComponent implements IsComponent
{
    private string $name = "DialogScrollContent";
    private string $from = "components/ui/dialog/DialogScrollContent.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
