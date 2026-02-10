<?php

namespace App\FluentCode\Schema\Components\Ui\Card;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CardContent extends BaseComponent implements IsComponent
{
    private string $name = "CardContent";
    private string $from = "components/ui/card/CardContent.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
