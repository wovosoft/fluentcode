<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarFooter extends BaseComponent implements IsComponent
{
    private string $name = "SidebarFooter";
    private string $from = "components/ui/sidebar/SidebarFooter.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
