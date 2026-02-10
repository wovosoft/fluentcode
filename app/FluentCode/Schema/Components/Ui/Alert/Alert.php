<?php

namespace App\FluentCode\Schema\Components\Ui\Alert;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Alert extends BaseComponent implements IsComponent
{
    private string $name = "Alert";
    private string $from = "components/ui/alert/Alert.vue";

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
