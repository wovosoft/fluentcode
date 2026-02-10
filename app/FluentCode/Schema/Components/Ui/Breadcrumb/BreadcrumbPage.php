<?php

namespace App\FluentCode\Schema\Components\Ui\Breadcrumb;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class BreadcrumbPage extends BaseComponent implements IsComponent
{
    private string $name = "BreadcrumbPage";
    private string $from = "components/ui/breadcrumb/BreadcrumbPage.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
