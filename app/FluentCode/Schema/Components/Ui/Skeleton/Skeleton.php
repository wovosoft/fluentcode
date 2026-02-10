<?php

namespace App\FluentCode\Schema\Components\Ui\Skeleton;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Skeleton extends BaseComponent implements IsComponent
{
    private string $name = "Skeleton";
    private string $from = "components/ui/skeleton/Skeleton.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
