<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends StoreDepartmentRequest
{
    public function authorize(): bool
    {
        $department = $this->route('department');

        return $department !== null && ($this->user()?->can('update', $department) ?? false);
    }

    /**
     * Ignore the current department when checking unique name and code.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $department = $this->route('department');
        $rules = parent::rules();

        $rules['name'] = ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department?->id)];
        $rules['code'] = ['required', 'string', 'max:10', 'alpha_num', Rule::unique('departments', 'code')->ignore($department?->id)];

        return $rules;
    }
}
