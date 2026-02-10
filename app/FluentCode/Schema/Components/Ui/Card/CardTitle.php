<?php

namespace App\FluentCode\Schema\Components\Ui\Card;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CardTitle extends BaseComponent implements IsComponent
{
    private string $name = "CardTitle";
    private string $from = "components/ui/card/CardTitle.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
