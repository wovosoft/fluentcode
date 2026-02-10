<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuTrigger extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuTrigger";
    private string $from = "components/ui/navigation-menu/NavigationMenuTrigger.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
