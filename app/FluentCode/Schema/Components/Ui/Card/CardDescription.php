<?php

namespace App\FluentCode\Schema\Components\Ui\Card;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CardDescription extends BaseComponent implements IsComponent
{
    private string $name = "CardDescription";
    private string $from = "components/ui/card/CardDescription.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
