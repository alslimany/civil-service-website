<?php

namespace Database\Seeders;

use App\Services\CivilServiceImporter;
use Illuminate\Database\Seeder;
use Throwable;

class CivilServiceSeeder extends Seeder
{
    public function run(): void
    {
        try {
            app(CivilServiceImporter::class)->import();
        } catch (Throwable $exception) {
            $this->command?->warn('Remote import failed, continuing with the current local defaults.');
        }
    }
}
