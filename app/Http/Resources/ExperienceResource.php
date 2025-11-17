<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'company_name' => $this->company_name,
            'position' => $this->position,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'responsibilities' => $this->responsibilities,
            'employee' => $this->whenLoaded('employee', function () {
                return [
                    'id' => $this->employee_id,
                    'first_name' => $this->employee->first_name ?? null,
                    'last_name' => $this->employee->last_name ?? null,
                ];
            }),
            'duration' => $this->calculateDuration(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function calculateDuration(): ?string
    {
        if (!$this->start_date) {
            return null;
        }

        $startDate = \Carbon\Carbon::parse($this->start_date);
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : \Carbon\Carbon::now();

        // Calculate total months difference
        $totalMonths = $startDate->diffInMonths($endDate);

        // Convert to years and remaining months
        $years = intval($totalMonths / 12);
        $months = $totalMonths % 12;

        if ($years > 0 && $months > 0) {
            return "{$years} ዓመት {$months} ወር";
        } elseif ($years > 0) {
            return "{$years} ዓመት";
        } elseif ($months > 0) {
            return "{$months} ወር";
        } else {
            return "ከአንድ ወር ያነሰ";
        }
    }
}
