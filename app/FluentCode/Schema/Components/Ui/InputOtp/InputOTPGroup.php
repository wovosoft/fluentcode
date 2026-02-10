<?php

namespace App\FluentCode\Schema\Components\Ui\InputOtp;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class InputOTPGroup extends BaseComponent implements IsComponent
{
    private string $name = "InputOTPGroup";
    private string $from = "components/ui/input-otp/InputOTPGroup.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
