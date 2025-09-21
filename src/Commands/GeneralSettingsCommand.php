<?php

namespace Medarbi\GeneralSettings\Commands;

use Illuminate\Console\Command;

class GeneralSettingsCommand extends Command
{
    public $signature = 'general-settings';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
