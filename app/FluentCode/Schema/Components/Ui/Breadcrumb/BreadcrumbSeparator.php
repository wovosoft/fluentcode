<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbSeparator extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbSeparator";
    private string $from = "components/ui/breadcrumb/BreadcrumbSeparator.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
