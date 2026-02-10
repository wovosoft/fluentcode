<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuIndicator extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuIndicator";
    private string $from = "components/ui/navigation-menu/NavigationMenuIndicator.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
