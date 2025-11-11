<?php

declare(strict_types=1);

namespace App\Http\Requests\Labs;

use Illuminate\Foundation\Http\FormRequest;

class StoreLabRunRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $panel = $this->input('lab_panel_id');
        if ($panel === '' || $panel === 'null') {
            $this->merge(['lab_panel_id' => null]);
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lab_panel_id' => ['required', 'integer', 'exists:lab_panels,id'],
            'provider' => ['nullable', 'string', 'max:255'],
            'run_at_local' => ['required', 'date'],
        ];
    }
}
