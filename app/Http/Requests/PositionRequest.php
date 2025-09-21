<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PositionRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    
    public function rules(): array {
    return [
    'department_id' => 'required|exists:departments,id',
    'name' => 'required|string|max:100',
    'level' => 'nullable|string|max:50',
    'description' => 'nullable|string',
    ];
    }
}
