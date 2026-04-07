<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120; // Job timeout (seconds)
    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Skip if no WhatsApp number
        if (empty($this->user->whatsappNumber)) {
            return;
        }

        // Prevent duplicate sending
        if ($this->user->whatsapp_sent_at) {
            return;
        }

        $number = $this->formatNumber($this->user->number);

        $mailData = [
            'fName' => ucfirst($this->user->fname),
            'lName' => ucfirst($this->user->lname),
        ];

        try {

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.back', compact('mailData'))->render()
            );

            // Mark as sent
            $this->user->update([
                'whatsapp_sent_at' => now()
            ]);

            Log::info("WhatsApp sent to {$number}");
        } catch (\Exception $e) {

            Log::error("Failed sending to {$number}: " . $e->getMessage());
        }
    }

    private function formatNumber($number)
    {
        if (substr($number, 0, 1) === '0' && strlen($number) === 11) {
            return '234' . substr($number, 1);
        }

        return $number;
    }
}
