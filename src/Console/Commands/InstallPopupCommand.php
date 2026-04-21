<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Console\Commands;

use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\warning;

final class InstallPopupCommand extends Command
{
    protected $signature = 'afea:install:popup
                            {--force : Overwrite existing configuration files}
                            {--no-migrate : Skip running database migrations}';

    protected $description = 'Publish and install the Afea Filament Popup module.';

    public function handle(): int
    {
        info('Installing afea/filament-popup...');

        $this->publishConfig();
        $this->publishTranslations();

        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->announceNextSteps();

        info('Popup module installed.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $configPath = config_path('afea-popup.php');
        $force = (bool) $this->option('force');

        if (file_exists($configPath) && ! $force) {
            warning('config/afea-popup.php already exists — skipped. Use --force to overwrite.');

            return;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-popup-config',
            '--force' => $force,
        ]);

        info('Published config/afea-popup.php.');
    }

    private function publishTranslations(): void
    {
        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-popup-translations',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published translations.');
    }

    private function runMigrations(): void
    {
        if (! confirm('Run popup migrations now?', default: true)) {
            warning('Skipped migrations. Run `php artisan migrate` later.');

            return;
        }

        $this->call('migrate', ['--force' => true]);
    }

    private function announceNextSteps(): void
    {
        $this->newLine();
        $this->line('  Next steps:');
        $this->line('    1. Register the plugin in your Filament panel:');
        $this->line('       ->plugin(\\Afea\\Cms\\Popup\\Filament\\PopupPlugin::make())');
        $this->line('    2. On the front-end, query `Popup::active()->get()->filter(fn ($p) => $p->matchesPath(request()->path()))`.');
        $this->newLine();
    }
}
