<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuItem extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuItem";
    private string $from = "components/ui/navigation-menu/NavigationMenuItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
