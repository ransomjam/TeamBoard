<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateNoticeRequest extends StoreNoticeRequest
{
    public function authorize(): bool
    {
        $notice = $this->route('notice');

        return $notice !== null && ($this->user()?->can('update', $notice) ?? false);
    }

    /**
     * Allow keeping an existing past expiry date when editing other fields,
     * while preventing setting a new date earlier than today.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $notice = $this->route('notice');

        $rules['expires_at'] = [
            'nullable',
            'date',
            Rule::when(
                fn (): bool => $this->input('expires_at') !== $notice?->expires_at?->toDateString(),
                ['after_or_equal:today']
            ),
        ];

        return $rules;
    }
}
