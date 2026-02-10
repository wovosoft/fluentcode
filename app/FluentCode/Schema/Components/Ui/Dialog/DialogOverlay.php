<?php

namespace App\FluentCode\Schema\Components\Ui\Dialog;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class DialogOverlay extends BaseComponent implements IsComponent
{
    private string $name = "DialogOverlay";
    private string $from = "components/ui/dialog/DialogOverlay.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
