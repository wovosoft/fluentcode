<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarRail extends BaseComponent implements IsComponent
{
    private string $name = "SidebarRail";
    private string $from = "components/ui/sidebar/SidebarRail.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
