<?php

namespace App\FluentCode\Schema\Components\Ui\Avatar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class AvatarFallback extends BaseComponent implements IsComponent
{
    private string $name = "AvatarFallback";
    private string $from = "components/ui/avatar/AvatarFallback.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
