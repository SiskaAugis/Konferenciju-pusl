<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'date' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', Rule::in(array_keys(__('conferences.countries')))],
            'participants_count' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }
}
