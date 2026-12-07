<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    public function authorize(): bool
    {
        $employee = $this->route('employee');

        return $employee !== null && ($this->user()?->can('update', $employee) ?? false);
    }

    /**
     * Reuse the employee rules, making password optional and ignoring the edited user's email.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');
        $rules = parent::rules();

        $rules['email'] = [
            'required',
            'string',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($employee?->id),
        ];
        $rules['password'] = ['nullable', 'string', Password::default(), 'confirmed'];
        $rules['remove_photo'] = ['nullable', 'boolean'];

        return $rules;
    }
}
