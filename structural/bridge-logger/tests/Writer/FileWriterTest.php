<?php

namespace Tests\Writer;

use PHPUnit\Framework\TestCase;
use App\Writer\FileWriter;

class FileWriterTest extends TestCase
{
    private string $testFile = __DIR__ . '/test-log.txt';

    protected function setUp(): void
    {
        if (file_exists($this->testFile)) {
            unlink($this->testFile);
        }
    }

    public function testWriteAndRead(): void
    {
        $writer = new FileWriter($this->testFile);
        $writer->write("Test log line");

        $lines = $writer->read();

        $this->assertCount(1, $lines);
        $this->assertEquals("Test log line", $lines[0]);
    }

    public function testClear(): void
    {
        $writer = new FileWriter($this->testFile);
        $writer->write("Line to clear");
        $writer->clear();

        $lines = $writer->read();
        $this->assertCount(0, $lines);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testFile)) {
            unlink($this->testFile);
        }
    }
}
