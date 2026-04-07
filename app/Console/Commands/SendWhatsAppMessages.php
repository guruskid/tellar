<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WhatsAppService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Jobs\SendWhatsAppJob;

class SendWhatsAppMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-whats-app-messages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp messages from an Excel sheet and remove sent numbers.';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $this->info('Queueing WhatsApp messages...');

        $users = User::whereNull('whatsapp_sent_at')
            ->whereNotNull('whatsappNumber')
            ->get();

        $delay = 0;

        foreach ($users as $user) {

            SendWhatsAppJob::dispatch($user)
                ->delay(now()->addSeconds($delay));

            $delay += 10; // 10 seconds spacing
        }

        $this->info('All messages queued successfully.');

        return Command::SUCCESS;
    }


    // public function handle()
    // {
    //     $this->info('Starting WhatsApp Xmas broadcast...');

    //     $users = User::select('number', 'fname', 'lname', 'whatsappNumber')->get();

    //     foreach ($users as $user) {

    //         // Skip if whatsappNumber is empty
    //         if (empty($user->whatsappNumber)) {
    //             continue;
    //         }

    //         // Format phone number
    //         if (substr($user->number, 0, 1) === '0' && strlen($user->number) === 11) {
    //             $internationalNumber = '234' . substr($user->number, 1);
    //         } else {
    //             $internationalNumber = $user->number;
    //         }

    //         $mailData = [
    //             'fName' => ucfirst($user->fname),
    //             'lName' => ucfirst($user->lname),
    //         ];

    //         // $numbers = [
    //         //     $internationalNumber,
    //         //     $user->whatsappNumber
    //         // ];

    //         // Send WhatsApp message
    //         sendWhatsAppMessage(
    //             $internationalNumber,
    //             view('template.whatsapp.back', compact('mailData'))->render()
    //         );

    //         // $this->info("Message sent to {$internationalNumber}");

    //         // Delay to avoid rate limits
    //         sleep(20);
    //     }

    //     $this->info('WhatsApp Xmas broadcast completed.');

    //     return Command::SUCCESS;
    // }


    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);

    //     // Load the Excel file
    //     $filePath = storage_path('app/public/Camp-3.xlsx'); // Adjust the path as needed
    //     $spreadsheet = IOFactory::load($filePath);
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $highestRow = $sheet->getHighestRow(); // Get the total number of rows in the sheet

    //     // Counter for successfully sent messages
    //     $sentCount = 0;
    //     $maxMessagesToSend = 200; // Set the maximum number of messages to send
    //     $timer = 30; // Set the delay in seconds

    //     // Send messages and delete numbers as they are sent
    //     for ($row = 1; $row <= $highestRow; $row++) {
    //         $number = $sheet->getCell('A' . $row)->getValue(); // Assuming numbers are in column A

    //         // Validate and format the phone number
    //         $number = $this->validatePhoneNumber($number);
    //         if (!$number) {
    //             continue; // Skip invalid numbers
    //         }

    //         try {
    //             // Send the WhatsApp message
    //             $whatsAppService->whatsApp($number, view('template.whatsapp.promo')->render());

    //             // Clear the number from the Excel sheet immediately after sending the message
    //             $sheet->setCellValue('A' . $row, ''); // Clear the number in column A for the processed row
    //             Log::info("Message sent successfully to $number.");

    //             // Increment the sent count
    //             $sentCount++;

    //             // Stop the loop after 50 messages have been sent
    //             // if ($sentCount >= $maxMessagesToSend) {
    //             //     Log::info("$maxMessagesToSend messages have been sent. Stopping.");
    //             //     break; // Exit the loop after sending the set number of messages
    //             // }
    //         } catch (\Exception $e) {
    //             // Log the error for debugging
    //             Log::error("Failed to send message to $number: " . $e->getMessage());
    //             continue; // Skip the current number and move to the next
    //         }

    //         // Add a delay to avoid spamming
    //         sleep($timer);
    //     }

    //     // After sending messages, remove empty cells (shift rows up)
    //     $this->removeEmptyRows($sheet);

    //     // Save the updated spreadsheet back to the file after clearing the numbers
    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save($filePath);

    //     Log::info("Messages sent and Excel file updated successfully.");
    // }

    /**
     * Validate phone number.
     */
    // private function validatePhoneNumber($number)
    // {
    //     // Add validation logic, e.g., check if the number is valid and in the correct format
    //     $number = preg_replace('/\D/', '', $number); // Remove non-numeric characters
    //     if (strlen($number) < 10 || strlen($number) > 15) {
    //         return false; // Invalid number
    //     }

    //     return $number;
    // }

    /**
     * Remove empty rows and shift remaining rows up.
     */
    // protected function removeEmptyRows($sheet)
    // {
    //     $highestRow = $sheet->getHighestRow();
    //     $highestColumn = $sheet->getHighestColumn();

    //     // Loop from the last row up to the first
    //     for ($row = $highestRow; $row >= 1; $row--) {
    //         $cellValue = $sheet->getCell('A' . $row)->getValue(); // Check the value in column A
    //         if (empty($cellValue)) {
    //             // If the cell is empty, remove the row
    //             $sheet->removeRow($row);
    //         }
    //     }

    //     // After removing rows, you may want to adjust the highest row value
    //     $sheet->calculateColumnWidths();
    // }
}
