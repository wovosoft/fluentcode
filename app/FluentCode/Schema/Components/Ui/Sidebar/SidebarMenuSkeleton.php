<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SidebarMenuSkeleton extends BaseComponent implements IsComponent
{
    private string $name = "SidebarMenuSkeleton";
    private string $from = "components/ui/sidebar/SidebarMenuSkeleton.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
