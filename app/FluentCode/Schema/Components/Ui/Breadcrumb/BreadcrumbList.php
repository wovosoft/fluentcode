<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbList extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbList";
    private string $from = "components/ui/breadcrumb/BreadcrumbList.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
