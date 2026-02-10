<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuViewport extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuViewport";
    private string $from = "components/ui/navigation-menu/NavigationMenuViewport.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
