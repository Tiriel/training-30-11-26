<?php

namespace App\Dto;

final readonly class PopularBook
{
    public function __construct(
        public int $id,
        public string $slug,
        public string $title,
        public bool $available,
    ) {}
}
