<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuButton extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuButton";
    private string $from = "components/ui/sidebar/SidebarMenuButton.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
