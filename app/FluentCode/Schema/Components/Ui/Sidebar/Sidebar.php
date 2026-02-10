<?php

namespace App\FluentCode\Schema\Components\Ui\Sidebar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class Sidebar extends BaseComponent implements IsComponent
{
    private string $name = "Sidebar";
    private string $from = "components/ui/sidebar/Sidebar.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
