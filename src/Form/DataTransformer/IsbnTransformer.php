<?php

namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class IsbnTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): mixed
    {
        return $value;
    }

    public function reverseTransform(mixed $value): mixed
    {
        if (null === $value) {
            return null;
        }

        $digits = str_replace(['-', ' '], '', $value);

        if (1 !== preg_match('/^\d{13}$/', $digits)) {
            throw new TransformationFailedException(
                \sprintf('"%s" is not 13 digits.', $value),
                invalidMessage: 'An ISBN-13 has 13 digits; '
                .'hyphens and spaces are allowed.',
            );
        }

        return $digits;
    }
}
