<?php

namespace App\Data;

use App\Data\Foo;

class Bar
{
    private Foo $foo;

    public function __construct(Foo $foo)
    {
        $this->foo = $foo;
    }

    public function greet()
    {
        return $this->foo->hello();
    }
}