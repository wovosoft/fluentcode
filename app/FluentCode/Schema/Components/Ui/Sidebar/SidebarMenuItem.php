<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuItem extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuItem";
    private string $from = "components/ui/sidebar/SidebarMenuItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
