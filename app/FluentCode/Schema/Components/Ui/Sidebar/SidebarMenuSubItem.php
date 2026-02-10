<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuSubItem extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuSubItem";
    private string $from = "components/ui/sidebar/SidebarMenuSubItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
