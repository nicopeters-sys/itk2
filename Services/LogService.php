<?php

namespace AsusOrder\Services;

class LogService
{
    public function log(string $message): void
    {
        file_put_contents(
            __DIR__ . '/../continue.log',
            date('Y-m-d H:i:s') . ' ' . $message . PHP_EOL,
            FILE_APPEND
        );
    }
}
