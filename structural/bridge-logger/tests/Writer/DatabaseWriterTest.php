<?php

namespace Tests\Writer;

use PHPUnit\Framework\TestCase;
use App\Writer\DatabaseWriter;

class DatabaseWriterTest extends TestCase
{
    private DatabaseWriter $writer;

    protected function setUp(): void
    {
        // SQLite en mémoire
        $this->writer = new DatabaseWriter('sqlite::memory:');
    }

    public function testWriteAndRead(): void
    {
        $this->writer->write("Hello from DB!");
        $logs = $this->writer->read();

        $this->assertCount(1, $logs);
        $this->assertEquals("Hello from DB!", $logs[0]);
    }

    public function testClear(): void
    {
        $this->writer->write("To be cleared");
        $this->writer->clear();
        $logs = $this->writer->read();

        $this->assertEmpty($logs);
    }
}
