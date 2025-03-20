<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\Mailer;

class SendEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $this->info('Starting email dispatch...');   

        // Send emails to users from the users table
        $users = DB::table('users')->select('email', 'fName', 'lName')->get();

        foreach ($users as $user) {

            $mailData = [
                'name' => 'Hi, ' . ucfirst($user->fName) . ' ' . ucfirst($user->lName),
            ];

            Mail::to($user->email)->send(new Mailer($mailData, 'template.down', 'Why Pay for 30 Days When Your Data Won’t Last That Long? 📢'));


            // $this->info("Email sent to user: {$user->fName} ({$user->email})");
        }

        // Get unique emails from transactions table that are NOT in the users table
        $transactionEmails = DB::table('transactions')
            ->select('email')
            ->whereNotIn('email', function ($query) {
                $query->select('email')->from('users');
            })
            ->distinct() // Ensure uniqueness
            ->pluck('email');

        foreach ($transactionEmails as $email) {

            $mailData = [
                'name' => 'Hi, Boss',
            ];

            Mail::to($email)->send(new Mailer($mailData, 'template.down', 'Why Pay for 30 Days When Your Data Won’t Last That Long? 📢'));


            // $this->info("Email sent to transaction email: $email");
        }

        // $this->info('Email dispatch completed.');
    }
}
