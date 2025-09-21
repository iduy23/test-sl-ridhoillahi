<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    
    public function rules(): array {
    $id = $this->route('department')?->id; // untuk unique ignore saat update
    return [
    'name' => 'required|string|max:100|unique:departments,name,' . $id,
    'code' => 'nullable|string|max:50|unique:departments,code,' . $id,
    'description' => 'nullable|string',
    ];
    }
}
