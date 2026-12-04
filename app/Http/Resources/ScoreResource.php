<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => new StudentResource($this->whenLoaded('student')),
            'schedule_id' => $this->schedule_id,
            'jenis' => $this->jenis,
            'nilai' => $this->nilai,
            'created_at' => $this->created_at,
        ];
    }
}
