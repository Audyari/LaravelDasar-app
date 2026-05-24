<?php

namespace App\Data;

interface HelloService
{
    public function sayHello(string $name): string;
}
