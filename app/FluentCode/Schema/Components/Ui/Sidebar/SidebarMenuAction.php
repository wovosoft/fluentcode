<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuAction extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuAction";
    private string $from = "components/ui/sidebar/SidebarMenuAction.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
