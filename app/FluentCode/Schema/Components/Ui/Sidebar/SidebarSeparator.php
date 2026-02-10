<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarSeparator extends BaseComponent implements IsComponent
{
    private string $name = "SidebarSeparator";
    private string $from = "components/ui/sidebar/SidebarSeparator.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
