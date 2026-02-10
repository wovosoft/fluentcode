<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuSubButton extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuSubButton";
    private string $from = "components/ui/sidebar/SidebarMenuSubButton.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
