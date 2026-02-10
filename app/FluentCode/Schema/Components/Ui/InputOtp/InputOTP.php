<?php

namespace App\FluentCode\Schema\Components\Ui\InputOtp;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class InputOTP extends BaseComponent implements IsComponent
{
    private string $name = "InputOTP";
    private string $from = "components/ui/input-otp/InputOTP.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
