<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuSub extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuSub";
    private string $from = "components/ui/sidebar/SidebarMenuSub.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
