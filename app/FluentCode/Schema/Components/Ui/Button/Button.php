<?php

namespace App\FluentCode\Schema\Components\Ui\Button;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Button extends BaseComponent implements IsComponent
{
    private string $name = "Button";
    private string $from = "components/ui/button/Button.vue";

    private ?string $variant = null;
    private ?string $size = null;

    public function variant(string $variant): self
    {
        $this->variant = $variant;
        return $this;
    }

    public function size(string $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
            "variant" => $this->variant,
            "size" => $this->size,
        ];
    }
}
