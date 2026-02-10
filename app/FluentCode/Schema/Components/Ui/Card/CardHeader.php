<?php

namespace App\FluentCode\Schema\Components\Ui\Card;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CardHeader extends BaseComponent implements IsComponent
{
    private string $name = "CardHeader";
    private string $from = "components/ui/card/CardHeader.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
