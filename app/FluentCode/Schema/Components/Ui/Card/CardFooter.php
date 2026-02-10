<?php

namespace App\FluentCode\Schema\Components\Ui\Card;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class CardFooter extends BaseComponent implements IsComponent
{
    private string $name = "CardFooter";
    private string $from = "components/ui/card/CardFooter.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
