<?php

namespace App\FluentCode\Schema\Components\Ui\Badge;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Badge extends BaseComponent implements IsComponent
{
    private string $name = "Badge";
    private string $from = "components/ui/badge/Badge.vue";

    private ?string $variant = null;

    public function variant(string $variant): self
    {
        $this->variant = $variant;
        return $this;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
            "variant" => $this->variant,
        ];
    }
}
