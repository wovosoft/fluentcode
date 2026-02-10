<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarHeader extends BaseComponent implements IsComponent
{
    private string $name = "SidebarHeader";
    private string $from = "components/ui/sidebar/SidebarHeader.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
