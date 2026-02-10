<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuButtonChild extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuButtonChild";
    private string $from = "components/ui/sidebar/SidebarMenuButtonChild.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
