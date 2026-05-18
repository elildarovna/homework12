<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Database;

class DatabaseTest extends TestCase
{
    public function testConnection(): void
    {
        $db = Database::connect();

        $this->assertNotNull($db);
    }

    public function testCreateTable(): void
    {
        $db = Database::connect();

        $db->exec("
            CREATE TABLE test (
                id INTEGER
            )
        ");

        $this->assertTrue(true);
    }

    public function testInsert(): void
    {
        $db = Database::connect();

        $db->exec("
            CREATE TABLE test (
                id INTEGER
            )
        ");

        $db->exec("
            INSERT INTO test (id)
            VALUES (1)
        ");

        $count = $db->query(
            "SELECT COUNT(*) FROM test"
        )->fetchColumn();

        $this->assertEquals(1, $count);
    }
}