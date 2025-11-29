<?php

namespace App\Console;

use App\Models\Schedule as ClassSchedule;
use App\Models\NotificationLog;
use Illuminate\Console\Scheduling\Schedule as ConsoleSchedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(ConsoleSchedule $schedule): void
    {
        $schedule->call(function () {
            $tomorrowSchedules = ClassSchedule::whereDate('start_time', now()->addDay()->toDateString())->get();

            foreach ($tomorrowSchedules as $item) {
                $recipients = $item->students->pluck('user_id')->toArray();
                $recipients[] = $item->lecturer->user_id;

                NotificationLog::create([
                    'type' => 'jadwal',
                    'title' => 'Pengingat Jadwal Besok',
                    'body' => "Anda memiliki kelas {$item->course->name} besok jam {$item->start_time->format('H:i')} di ruang {$item->room->name}",
                    'recipients' => json_encode($recipients),
                    'channel' => 'in_app',
                    'status' => 'pending',
                    'meta' => json_encode(['schedule_id' => $item->id]),
                ]);

                \Log::info("Scheduler testing: " . now());
            }
        })->everyMinute();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
