<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbLink extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbLink";
    private string $from = "components/ui/breadcrumb/BreadcrumbLink.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
