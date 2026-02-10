<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarGroup extends BaseComponent implements IsComponent
{
    private string $name = "SidebarGroup";
    private string $from = "components/ui/sidebar/SidebarGroup.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
