<?php

namespace AsusOrder\Helpers;

class ConfigHelper
{
    public static function getUser(): string
    {
        return getenv('CONTINUE_USER') ?: '';
    }

    public static function getPassword(): string
    {
        return getenv('CONTINUE_PASSWORD') ?: '';
    }

    public static function getOrganisation(): string
    {
        return 'apigmbh';
    }

    public static function isDebug(): bool
    {
        return true;
    }
}
