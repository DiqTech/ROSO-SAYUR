<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramSetWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:set-webhook {url : The ngrok or public URL of the application}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the Telegram bot webhook to a dynamic URL (e.g., ngrok)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $url = $this->argument('url');
        
        // Ensure URL starts with https://
        if (!str_starts_with($url, 'https://')) {
            $this->error('The webhook URL must use HTTPS.');
            return;
        }

        $webhookUrl = rtrim($url, '/') . '/webhook/telegram';

        try {
            $response = Telegram::setWebhook(['url' => $webhookUrl]);
            
            if ($response) {
                $this->info("✅ Webhook successfully set to: {$webhookUrl}");
            } else {
                $this->error('❌ Failed to set webhook.');
            }
        } catch (\Exception $e) {
            $this->error('Error setting webhook: ' . $e->getMessage());
        }
    }
}
