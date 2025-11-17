<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tracking_code' => $this->tracking_code,
            'employee_code' => $this->employee_code,
            'employee_name' => $this->employee_name,
            'employee_email' => $this->employee_email,
            'current_department' => $this->current_department,
            'current_position' => $this->current_position,
            'appeal_title' => $this->appeal_title,
            'appeal_description' => $this->appeal_description,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'admin_response' => $this->admin_response,
            'reviewer' => $this->whenLoaded('reviewer', fn() => [
                'id' => $this->reviewer->id,
                'name' => $this->reviewer->name
            ]),
            'reviewed_at' => $this->reviewed_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s')
        ];
    }
}
