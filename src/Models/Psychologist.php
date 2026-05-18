<?php

namespace App\Models;

class Psychologist
{
    public function getName(string $name): string
    {
        return $name;
    }

    public function isAdult(int $age): bool
    {
        return $age >= 18;
    }
}