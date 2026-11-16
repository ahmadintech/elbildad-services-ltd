<?php

namespace App\Console\Commands;

use App\Services\Zainpay\ZainpayService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CreateZainboxCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zainpay:create-zainbox
                            {--name= : Name of the new Zainbox (e.g. "Elbildad Scholarships")}
                            {--prefix= : Code name prefix (e.g. "SCHOLAR")}
                            {--tags= : Comma separated tags (e.g. "scholarship,education,china")}
                            {--callback= : Webhook callback URL}
                            {--email= : Notification email for this zainbox}
                            {--set-scholarship-env : Automatically save the new zainboxCode to .env as ZAINPAY_SCHOLARSHIP_ZAINBOX_CODE}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Zainbox via Zainpay API and optionally update .env for scholarship payments';

    /**
     * Execute the console command.
     */
    public function handle(ZainpayService $zainpay): int
    {
        $this->info('========================================================');
        $this->info('       Zainpay: Create New Zainbox Generator           ');
        $this->info('========================================================');

        $name = $this->option('name') ?: $this->ask('Enter Zainbox Name', 'Elbildad Scholarships');
        $prefix = $this->option('prefix') ?: $this->ask('Enter Code Name Prefix (short alphanumeric)', 'SCHOLAR');
        $tags = $this->option('tags') ?: $this->ask('Enter Tags (comma separated)', 'scholarship,education,china');
        $defaultCallback = url('/webhooks/zainpay');
        $callback = $this->option('callback') ?: $this->ask('Enter Callback Webhook URL', $defaultCallback);
        $defaultEmail = config('mail.from.address', 'support@elbildadservices.ng');
        $email = $this->option('email') ?: $this->ask('Enter Notification Email', $defaultEmail);

        $payload = [
            'name' => $name,
            'tags' => $tags,
            'codeNamePrefix' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $prefix)),
            'callbackUrl' => $callback,
            'emailNotification' => $email,
        ];

        $this->line('');
        $this->comment('Connecting to Zainpay API with payload:');
        $this->line(json_encode($payload, JSON_PRETTY_PRINT));
        $this->line('');

        $result = $zainpay->createZainbox($payload);

        if (!$result['success']) {
            $this->error('Failed to create Zainbox!');
            $this->error('Reason: ' . ($result['message'] ?? 'Unknown error'));
            if (isset($result['data'])) {
                $this->line(json_encode($result['data'], JSON_PRETTY_PRINT));
            }
            return Command::FAILURE;
        }

        $data = $result['data'] ?? [];
        $inner = $data['data'] ?? $data;
        $zainboxCode = $inner['codeName'] ?? $inner['zainboxCode'] ?? $inner['code'] ?? null;

        $this->info('✓ Zainbox created successfully!');
        if ($zainboxCode) {
            $this->line('');
            $this->info("Generated Zainbox Code: <comment>{$zainboxCode}</comment>");
            $this->line('');
        } else {
            $this->comment('Response payload: ' . json_encode($data));
        }

        $autoSave = $this->option('set-scholarship-env')
            || $this->confirm('Do you want to save this as ZAINPAY_SCHOLARSHIP_ZAINBOX_CODE in .env?', true);

        if ($autoSave && $zainboxCode) {
            $this->updateEnvFile('ZAINPAY_SCHOLARSHIP_ZAINBOX_CODE', $zainboxCode);
            $this->info("✓ .env file updated with ZAINPAY_SCHOLARSHIP_ZAINBOX_CODE={$zainboxCode}");
        }

        return Command::SUCCESS;
    }

    /**
     * Update or append key in .env file
     */
    protected function updateEnvFile(string $key, string $value): void
    {
        $path = base_path('.env');
        if (!File::exists($path)) {
            return;
        }

        $content = File::get($path);
        if (str_contains($content, "{$key}=")) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";
            $content = preg_replace($pattern, $replacement, $content);
        } else {
            $content .= PHP_EOL . "{$key}={$value}" . PHP_EOL;
        }

        File::put($path, $content);
    }
}

