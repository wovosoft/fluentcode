<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarGroupLabel extends BaseComponent implements IsComponent
{
    private string $name = "SidebarGroupLabel";
    private string $from = "components/ui/sidebar/SidebarGroupLabel.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
