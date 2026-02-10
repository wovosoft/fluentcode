<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarProvider extends BaseComponent implements IsComponent
{
    private string $name = "SidebarProvider";
    private string $from = "components/ui/sidebar/SidebarProvider.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
