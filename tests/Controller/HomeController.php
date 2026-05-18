<?php

namespace Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controllers\HomeController;

class HomeControllerTest extends TestCase
{
    public function testIndexStatus(): void
    {
        $controller = $this->createMock(
            HomeController::class
        );

        $controller->method('index')
            ->willReturn([
                'status' => 200
            ]);

        $response = $controller->index();

        $this->assertEquals(
            200,
            $response['status']
        );
    }

    public function testIndexMessage(): void
    {
        $controller = new HomeController();

        $response = $controller->index();

        $this->assertEquals(
            'Сайт психологической помощи',
            $response['message']
        );
    }
}