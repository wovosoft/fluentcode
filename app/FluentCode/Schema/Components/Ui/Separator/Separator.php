<?php

namespace App\FluentCode\Schema\Components\Ui\Separator;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Separator extends BaseComponent implements IsComponent
{
    private string $name = "Separator";
    private string $from = "components/ui/separator/Separator.vue";

    private ?string $orientation = null;
    private ?bool $decorative = null;

    public function orientation(string $orientation): self
    {
        $this->orientation = $orientation;
        return $this;
    }

    public function decorative(bool $decorative = true): self
    {
        $this->decorative = $decorative;
        return $this;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
            "orientation" => $this->orientation,
            "decorative" => $this->decorative,
        ];
    }
}
