<?php

namespace App\Console\Commands;

use App\Support\Theory\CombinationGenerator;
use App\Support\Theory\CombinationVerifier;
use Illuminate\Console\Command;

class GenerateTheoryCombinations extends Command
{
    protected $signature = 'theory:generate-combinations {--fresh : Replace previously saved combinations}';

    protected $description = 'Generate and store official theory-test combinations for categories A, B, C, and D';

    public function handle(CombinationGenerator $generator, CombinationVerifier $verifier): int
    {
        $created = $generator->generate((bool) $this->option('fresh'));
        $issues = $verifier->issues();

        if ($issues !== []) {
            foreach ($issues as $issue) {
                $this->error($issue);
            }

            return self::FAILURE;
        }

        $this->info('Saved '.$created.' theory-test combinations.');

        return self::SUCCESS;
    }
}
