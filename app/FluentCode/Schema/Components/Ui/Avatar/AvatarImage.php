<?php

namespace App\FluentCode\Schema\Components\Ui\Avatar;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class AvatarImage extends BaseComponent implements IsComponent
{
    private string $name = "AvatarImage";
    private string $from = "components/ui/avatar/AvatarImage.vue";

    private ?string $src = null;
    private ?string $alt = null;

    public function src(string $src): self
    {
        $this->src = $src;
        return $this;
    }

    public function alt(string $alt): self
    {
        $this->alt = $alt;
        return $this;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
            "src" => $this->src,
            "alt" => $this->alt,
        ];
    }
}
