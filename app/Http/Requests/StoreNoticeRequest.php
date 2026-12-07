<?php

namespace App\Http\Requests;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Models\Notice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNoticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Notice::class) ?? false;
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
            'body' => ['required', 'string', 'max:10000'],
            'category' => ['required', Rule::enum(NoticeCategory::class)],
            'priority' => ['required', Rule::enum(NoticePriority::class)],
            'status' => ['required', Rule::enum(NoticeStatus::class)],
            'expires_at' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
