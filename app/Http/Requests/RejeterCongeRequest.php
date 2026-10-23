<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejeterCongeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'motif_rejet' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'motif_rejet.required' => 'Le motif de rejet est obligatoire.',
            'motif_rejet.min'      => 'Le motif doit contenir au moins 10 caractères.',
        ];
    }
}
