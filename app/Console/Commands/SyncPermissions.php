<?php

namespace App\Console\Commands;

use App\Services\PermissionRegistry;
use Illuminate\Console\Command;

class SyncPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync all system menu and action permissions, configure default role presets, and reset cache';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Syncing system permissions and role presets...');

        PermissionRegistry::syncAll();

        $this->info('✓ All menu and action permissions seeded successfully.');
        $this->info('✓ Default role presets (accountant, finance, agent, customer, visa) updated.');
        $this->info('✓ Super admin / admin / owner granted all permissions.');
        $this->info('✓ Permission cache cleared.');

        return Command::SUCCESS;
    }
}
