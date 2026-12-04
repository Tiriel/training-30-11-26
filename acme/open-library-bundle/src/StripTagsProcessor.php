<?php

namespace Acme\OpenLibraryBundle;

use Acme\OpenLibraryBundle\SummaryProcessorInterface;

final class StripTagsProcessor implements SummaryProcessorInterface
{

    public function process(string $summary): string
    {
        return trim(strip_tags($summary));
    }
}
