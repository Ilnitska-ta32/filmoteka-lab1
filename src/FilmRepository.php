<?php

namespace App;

use RuntimeException;

/** Читає фільми з JSON-файлу. */
final class FilmRepository
{
    public function __construct(private readonly string $file)
    {
    }

    public function all(): array
    {
        if (!is_readable($this->file)) {
            throw new RuntimeException('Файл з даними недоступний');
        }

        return json_decode(file_get_contents($this->file), true, 512, JSON_THROW_ON_ERROR);
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $film) {
            if ($film['id'] === $id) {
                return $film;
            }
        }

        return null;
    }
}
