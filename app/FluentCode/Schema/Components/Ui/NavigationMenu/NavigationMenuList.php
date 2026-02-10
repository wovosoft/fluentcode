<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuList extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuList";
    private string $from = "components/ui/navigation-menu/NavigationMenuList.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
