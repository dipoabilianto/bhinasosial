<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Academic\Transcript;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TranscriptGenerated extends Notification
{
    use Queueable;

    public function __construct(
        public Transcript $transcript,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'transcript_generated',
            'transcript_id' => $this->transcript->id,
            'student_name' => $this->transcript->student->nama_lengkap,
            'nomor_transkrip' => $this->transcript->nomor_transkrip,
            'message' => "Transkrip {$this->transcript->nomor_transkrip} untuk {$this->transcript->student->nama_lengkap} telah dibuat.",
        ];
    }
}
