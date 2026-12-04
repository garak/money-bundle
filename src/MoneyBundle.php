<?php

namespace Garak\Money;

use Symfony\Component\HttpKernel\Bundle\Bundle;

final class MoneyBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
