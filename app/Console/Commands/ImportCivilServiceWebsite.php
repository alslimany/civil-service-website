<?php

namespace App\Console\Commands;

use App\Services\CivilServiceImporter;
use Illuminate\Console\Command;

class ImportCivilServiceWebsite extends Command
{
    protected $signature = 'civil-service:import';

    protected $description = 'Import seed data from the current civil-service.gov.ly website';

    public function handle(CivilServiceImporter $importer): int
    {
        $this->info('Importing website data...');
        $importer->import();
        $this->info('Import complete.');

        return self::SUCCESS;
    }
}
