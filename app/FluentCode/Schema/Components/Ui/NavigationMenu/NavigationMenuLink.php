<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuLink extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuLink";
    private string $from = "components/ui/navigation-menu/NavigationMenuLink.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
