<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EndorsementResource extends JsonResource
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
            'skill_name' => $this->skill_name,
            'endorsed_by' => $this->endorsed_by,
            'endorsement_date' => $this->endorsement_date,
            'endorsement_message' => $this->endorsement_message,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            // Remove skill relationship and endorsedBy references since we use skill_name directly
        ];
    }
}
