<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticeController extends Controller
{
    /**
     * List all announcements (published, draft and expired) for administration.
     */
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();
        $priority = $request->string('priority')->toString();
        $status = $request->string('status')->toString();

        $query = Notice::query()->with('author.department');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if (NoticeCategory::tryFrom($category)) {
            $query->where('category', $category);
        }

        if (NoticePriority::tryFrom($priority)) {
            $query->where('priority', $priority);
        }

        if (NoticeStatus::tryFrom($status)) {
            $query->where('status', $status);
        }

        $notices = $query->latest()->paginate(12)->withQueryString();

        return view('admin.notices.index', [
            'notices' => $notices,
            'categories' => NoticeCategory::cases(),
            'priorities' => NoticePriority::cases(),
            'statuses' => NoticeStatus::cases(),
            'filters' => [
                'search' => $search,
                'category' => $category,
                'priority' => $priority,
                'status' => $status,
            ],
        ]);
    }
}
