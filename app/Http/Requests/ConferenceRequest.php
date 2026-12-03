<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation rules shared by the conference create and update forms.
 */
class ConferenceRequest extends FormRequest
{
    /**
     * Access to the routes is restricted by the "auth" middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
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
