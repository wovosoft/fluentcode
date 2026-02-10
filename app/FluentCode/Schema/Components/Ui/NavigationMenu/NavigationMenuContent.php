<?php

namespace App\FluentCode\Schema\Components\Ui\NavigationMenu;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class NavigationMenuContent extends BaseComponent implements IsComponent
{
    private string $name = "NavigationMenuContent";
    private string $from = "components/ui/navigation-menu/NavigationMenuContent.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
