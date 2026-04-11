<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Http\Controllers\TelegramWebhookController;
use App\Services\FuzzyTsukamotoService;
use Exception;

class TelegramPollingCommand extends Command
{
    protected $signature = 'bot:listen';
    protected $description = 'Mendengarkan chat telegram masuk tanpa perlu URL public (Ngrok)';

    public function handle(FuzzyTsukamotoService $fuzzyService)
    {
        $this->info("🧹 Menghapus konfigurasi Webhook sebelumnya (agar Polling bisa berjalan)...");
        try {
            Telegram::removeWebhook();
        } catch (Exception $e) {
            // Abaikan
        }

        $this->info("🤖 Bot sedang mendengarkan pesan baru... (Tekan Ctrl+C untuk berhenti)");

        $offset = 0;
        $controller = new TelegramWebhookController();

        while (true) {
            try {
                $updates = Telegram::getUpdates(['offset' => $offset, 'timeout' => 30]);

                foreach ($updates as $update) {
                    $offset = $update->getUpdateId() + 1;
                    $message = $update->getMessage();

                    if ($message) {
                        $chatId = $message->getChat()->getId();
                        $ownerId = env('TELEGRAM_OWNER_CHAT_ID');
                        
                        $text = $message->getText();
                        if ($text) {
                            $this->info("Menerima log pesan: " . $text);

                            if ((string)$chatId !== (string)$ownerId) {
                                $this->warn("Abaikan pesan dari non-owner ($chatId)");
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => 'Maaf, bot ini privat.'
                                ]);
                                continue;
                            }

                            // Pass ke logika webhook yang sama
                            if (str_starts_with($text, '/')) {
                                $controller->handleCommands($chatId, $text);
                            } else {
                                $controller->parsePermintaanInput($chatId, $text, $fuzzyService);
                            }
                        }
                    }
                }
            } catch (Exception $e) {
                $this->error("Koneksi Error: " . $e->getMessage());
                sleep(2);
            }
            
            // Jeda 500ms agar CPU tidak 100%
            usleep(500000); 
        }
    }
}
