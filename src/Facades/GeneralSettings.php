<?php

namespace Medarbi\GeneralSettings\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Medarbi\GeneralSettings\GeneralSettings
 */
class GeneralSettings extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Medarbi\GeneralSettings\GeneralSettings::class;
    }
}
