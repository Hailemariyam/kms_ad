<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // Include employees data when loaded
            'employees_count' => $this->when($this->relationLoaded('employees'), $this->employees_count ?? $this->employees->count()),
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            // Include positions breakdown when employees are loaded
            'positions' => $this->when($this->relationLoaded('employees'), function () {
                return $this->employees->groupBy('position')->map(function ($employees, $position) {
                    return [
                        'position' => $position,
                        'count' => $employees->count(),
                    ];
                })->values();
            }),
        ];
    }
}
