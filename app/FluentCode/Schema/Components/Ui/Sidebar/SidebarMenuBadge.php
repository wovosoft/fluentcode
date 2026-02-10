<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuBadge extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuBadge";
    private string $from = "components/ui/sidebar/SidebarMenuBadge.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
