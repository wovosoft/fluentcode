<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbItem extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbItem";
    private string $from = "components/ui/breadcrumb/BreadcrumbItem.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
