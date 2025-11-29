<?php

namespace App\Observers;

use App\Models\Schedule;
use App\Models\NotificationLog;

class ScheduleObserver
{
    public function updated(Schedule $schedule)
    {
        // Jika ada perubahan jam, ruang, atau dosen
        if ($schedule->isDirty(['room_id', 'start_time', 'lecturer_id'])) {
            $recipients = $schedule->students->pluck('user_id')->toArray(); // mahasiswa
            $recipients[] = $schedule->lecturer->user_id; // dosen

            NotificationLog::create([
                'type' => 'jadwal',
                'title' => 'Perubahan Jadwal',
                'body' => "Jadwal {$schedule->course->name} berubah: ruang {$schedule->room->name}, jam {$schedule->start_time}",
                'recipients' => $recipients,
                'channel' => 'in_app',
                'status' => 'pending',
                'meta' => [
                    'schedule_id' => $schedule->id,
                ],
            ]);
        }
    }
}
