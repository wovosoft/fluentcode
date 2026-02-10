<?php

namespace App\FluentCode\Schema\Components\Ui\Sheet;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class SheetFooter extends BaseComponent implements IsComponent
{
    private string $name = "SheetFooter";
    private string $from = "components/ui/sheet/SheetFooter.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
