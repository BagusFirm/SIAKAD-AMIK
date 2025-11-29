<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPendingNotifications implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $pendingLogs = NotificationLog::where('status', 'pending')->get();

        foreach ($pendingLogs as $log) {

            $recipients = json_decode($log->recipients, true); // array user_id

            foreach ($recipients as $userId) {
                $user = User::find($userId);

                if (!$user) continue;

                // 1. Kirim NOTIFIKASI FILAMENT (in-app)
                Notification::make()
                    ->title($log->title)
                    ->body($log->body)
                    ->success()
                    ->sendToDatabase($user);

                // 2. Kirim EMAIL
                Mail::raw($log->body, function ($message) use ($user, $log) {
                    $message->to($user->email)
                        ->subject($log->title);
                });
            }

            // Update status setelah dikirim
            $log->update(['status' => 'sent']);
        }
    }
}
