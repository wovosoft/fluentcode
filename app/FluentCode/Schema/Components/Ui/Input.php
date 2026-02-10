<?php

namespace App\FluentCode\Schema\Components\Ui;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Input extends BaseComponent implements IsComponent
{
    private string $name = "Input";
    private string $from = "components/ui/input/Input.vue";


    private string $type = 'text';

    public function type(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function step(string $step): self
    {
        $this->step = $step;
        return $this;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
