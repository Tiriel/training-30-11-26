<?php

namespace App\Serialization\Converters;

use Symfony\Component\Serializer\NameConverter\NameConverterInterface;
use function Symfony\Component\String\u;

final class HumanHeadersNameConverter implements NameConverterInterface
{
    public function normalize(
        string $propertyName, ?string $class = null, ?string $format = null, array $context = [],
    ): string {
        //return ucfirst(strtolower(preg_replace('/(?<!^)[A-Z]/', ' $0', $propertyName)));
        return u($propertyName)
            ->replaceMatches('/(?<!^)[A-Z]/', fn($matches) => ' '.$matches[0])
            ->lower()
            ->title()
            ->toString();
    }

    public function denormalize(
        string $propertyName, ?string $class = null, ?string $format = null, array $context = [],
    ): string {
        //return lcfirst(str_replace(' ', '', ucwords($propertyName)));
        return u($propertyName)->lower()->camel()->toString();
    }
}
