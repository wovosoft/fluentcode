<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbEllipsis extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbEllipsis";
    private string $from = "components/ui/breadcrumb/BreadcrumbEllipsis.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
