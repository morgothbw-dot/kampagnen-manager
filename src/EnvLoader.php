<?php

declare(strict_types=1);

namespace App;

final class EnvLoader
{
    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$key, $value] = array_pad(explode('=', $line, 2), 2, null);
            if ($key === null || $value === null) {
                continue;
            }

            $key = trim($key);
            $value = trim($value);

            if ($key === '') {
                continue;
            }

            putenv(sprintf('%s=%s', $key, $value));
        }
    }
}
