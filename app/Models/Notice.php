<?php

namespace App\Models;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use Database\Factories\NoticeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'body',
    'category',
    'priority',
    'status',
    'published_at',
    'expires_at',
])]
class Notice extends Model
{
    /** @use HasFactory<NoticeFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => NoticeCategory::class,
            'priority' => NoticePriority::class,
            'status' => NoticeStatus::class,
            'published_at' => 'datetime',
            'expires_at' => 'date',
        ];
    }

    /**
     * The employee who wrote the announcement.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Only announcements that are published and have not expired.
     *
     * @param  Builder<Notice>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('status', NoticeStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function (Builder $query): void {
                $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today());
            });
    }
}
