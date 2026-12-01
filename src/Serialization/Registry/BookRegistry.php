<?php

namespace App\Serialization\Registry;

enum BookRegistry
{
    public const string LIST = 'book:list';
    public const string DETAILS = 'book:details';
    public const string EXPORT = 'book:export';
}
