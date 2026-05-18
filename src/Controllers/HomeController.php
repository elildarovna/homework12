<?php

namespace App\Controllers;

class HomeController
{
    public function index(): array
    {
        return [
            'status' => 200,
            'message' => 'Сайт психологической помощи'
        ];
    }
}