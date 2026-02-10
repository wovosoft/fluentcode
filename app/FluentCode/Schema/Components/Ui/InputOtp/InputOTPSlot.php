<?php

namespace App\FluentCode\Schema\Components\Ui\InputOtp;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class InputOTPSlot extends BaseComponent implements IsComponent
{
    private string $name = "InputOTPSlot";
    private string $from = "components/ui/input-otp/InputOTPSlot.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
