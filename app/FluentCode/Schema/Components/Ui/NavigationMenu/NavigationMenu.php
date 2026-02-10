<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenu extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenu";
    private string $from = "components/ui/navigation-menu/NavigationMenu.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
