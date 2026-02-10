<?php

namespace App\FluentCode\Schema\Components\Ui\Spinner;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Spinner extends BaseComponent implements IsComponent
{
    private string $name = "Spinner";
    private string $from = "components/ui/spinner/Spinner.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
