<?php 

namespace App;

use App\Writer\LogWriterInterface;

abstract class Logger {
    protected LogWriterInterface $writer;

    public function __construct(LogWriterInterface $writer) {
        $this->writer = $writer;
    }

    public function log(string $message): void {
        $this->writer->write($this->format($message));
    }

    public function getLogs(): array {
        return $this->writer->read();
    }

    public function clearLogs(): void {
        $this->writer->clear();
    }

    abstract protected function format(string $message): string;
}
