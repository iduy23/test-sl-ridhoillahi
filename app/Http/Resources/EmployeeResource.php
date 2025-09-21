<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray($request)
    {
    return [
    'id' => $this->id,
    'employee_code' => $this->employee_code,
    'name' => $this->name,
    'email' => $this->email,
    'department' => $this->department->name ?? null,
    'position' => $this->position->name ?? null,
    'status' => $this->status,
    ];
    }
}
