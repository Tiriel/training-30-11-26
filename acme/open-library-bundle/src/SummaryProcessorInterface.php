<?php

namespace Acme\OpenLibraryBundle;

interface SummaryProcessorInterface
{
    public function process(string $summary): string;
}
