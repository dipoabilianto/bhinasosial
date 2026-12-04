<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\MasterData\Student;
use App\Models\MasterData\Subject;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ScoreEntered extends Notification
{
    use Queueable;

    public function __construct(
        public Student $student,
        public Subject $subject,
        public string $jenis,
        public float $nilai,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'score_entered',
            'student_id' => $this->student->id,
            'student_name' => $this->student->nama_lengkap,
            'subject_name' => $this->subject->nama,
            'jenis' => $this->jenis,
            'nilai' => $this->nilai,
            'message' => "Nilai {$this->jenis} {$this->subject->nama} siswa {$this->student->nama_lengkap} telah diinput.",
        ];
    }
}
