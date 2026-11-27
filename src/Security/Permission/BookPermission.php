<?php

namespace App\Security\Permission;

// Attribute registry: a domain concept, not a voter detail
enum BookPermission
{
    public const string EDIT_DETAILS = 'book.edit_details';
    public const string CHANGE_AVAILABILITY = 'book.change_availability';
}
