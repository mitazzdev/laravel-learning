<?php

namespace App\Http\Requests;

use App\Models\ClientProject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'client_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:160'],
            'status' => ['required', Rule::in(array_keys(ClientProject::statusOptions()))],
            'priority' => ['required', Rule::in(array_keys(ClientProject::priorityOptions()))],
            'deadline' => ['nullable', 'date'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'summary' => ['required', 'string', 'max:1000'],
        ];
    }
}
