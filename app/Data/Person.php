<?php

namespace App\Data;

class Person
{

    public function __construct(public string $firstName, public string $lastName) {}

    public function getFullName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }
}
