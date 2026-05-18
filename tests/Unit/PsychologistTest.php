<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Psychologist;

class PsychologistTest extends TestCase
{
    public function testGetName(): void
    {
        $psychologist = new Psychologist();

        $this->assertEquals(
            'Анна',
            $psychologist->getName('Анна')
        );
    }

    public function testAdult(): void
    {
        $psychologist = new Psychologist();

        $this->assertTrue(
            $psychologist->isAdult(20)
        );
    }

    public function testNotAdult(): void
    {
        $psychologist = new Psychologist();

        $this->assertFalse(
            $psychologist->isAdult(15)
        );
    }

    /**
     * @dataProvider ageProvider
     */
    public function testAgeProvider($age, $result): void
    {
        $psychologist = new Psychologist();

        $this->assertEquals(
            $result,
            $psychologist->isAdult($age)
        );
    }

    public static function ageProvider(): array
    {
        return [
            [18, true],
            [10, false]
        ];
    }

    public function testString(): void
    {
        $this->assertIsString('test');
    }
}