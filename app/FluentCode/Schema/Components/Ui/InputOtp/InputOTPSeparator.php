<?php

namespace App\FluentCode\Schema\Components\Ui\InputOtp;

use App\FluentCode\Interfaces\IsComponent;
use App\FluentCode\Schema\Components\BaseComponent;

class InputOTPSeparator extends BaseComponent implements IsComponent
{
    private string $name = "InputOTPSeparator";
    private string $from = "components/ui/input-otp/InputOTPSeparator.vue";

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "from" => $this->from,
        ];
    }
}
