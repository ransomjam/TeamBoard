<?php

namespace App\Http\Controllers;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NoticeController extends Controller
{
    /**
     * List published, active announcements with search and category/priority filters.
     * Passing ?scope=mine shows all announcements created by the current employee (including drafts).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Notice::class);

        $scope = $request->string('scope')->toString();
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();
        $priority = $request->string('priority')->toString();

        $query = Notice::query()->with('author.department');

        if ($scope === 'mine') {
            $query->where('user_id', $request->user()->id);
        } else {
            $query->visible();
        }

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

        $notices = $query
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'important' THEN 2 ELSE 3 END")
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('notices.index', [
            'notices' => $notices,
            'categories' => NoticeCategory::cases(),
            'priorities' => NoticePriority::cases(),
            'filters' => [
                'scope' => $scope,
                'search' => $search,
                'category' => $category,
                'priority' => $priority,
            ],
        ]);
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create(): View
    {
        Gate::authorize('create', Notice::class);

        return view('notices.create', [
            'categories' => NoticeCategory::cases(),
            'priorities' => NoticePriority::cases(),
            'statuses' => NoticeStatus::cases(),
        ]);
    }

    /**
     * Store a newly created announcement in MySQL.
     */
    public function store(StoreNoticeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $status = NoticeStatus::from($validated['status']);

        $notice = $request->user()->notices()->create([
            ...$validated,
            'published_at' => $status === NoticeStatus::Published ? now() : null,
        ]);

        return redirect()
            ->route('notices.show', $notice)
            ->with('status', 'Announcement created successfully.');
    }

    /**
     * Display a single announcement.
     */
    public function show(Notice $notice): View
    {
        Gate::authorize('view', $notice);

        return view('notices.show', [
            'notice' => $notice->load('author.department'),
        ]);
    }

    /**
     * Show the form for editing an existing announcement.
     */
    public function edit(Notice $notice): View
    {
        Gate::authorize('update', $notice);

        return view('notices.edit', [
            'notice' => $notice,
            'categories' => NoticeCategory::cases(),
            'priorities' => NoticePriority::cases(),
            'statuses' => NoticeStatus::cases(),
        ]);
    }

    /**
     * Update an existing announcement in MySQL.
     */
    public function update(UpdateNoticeRequest $request, Notice $notice): RedirectResponse
    {
        $validated = $request->validated();
        $status = NoticeStatus::from($validated['status']);

        $publishedAt = match ($status) {
            NoticeStatus::Published => $notice->published_at ?? now(),
            NoticeStatus::Draft => null,
        };

        $notice->update([
            ...$validated,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('notices.show', $notice)
            ->with('status', 'Announcement updated successfully.');
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Request $request, Notice $notice): RedirectResponse
    {
        Gate::authorize('delete', $notice);

        $notice->delete();

        $redirectTo = $request->input('redirect_to') === 'admin'
            ? route('admin.notices.index')
            : route('notices.index');

        return redirect($redirectTo)->with('status', 'Announcement deleted successfully.');
    }
}
