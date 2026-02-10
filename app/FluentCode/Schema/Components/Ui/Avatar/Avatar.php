<?php

namespace App\FluentCode\Schema\Components\Ui\Avatar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Avatar extends BaseComponent implements IsComponent
{
    private string $name = "Avatar";
    private string $from = "components/ui/avatar/Avatar.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
