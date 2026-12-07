<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NoticeStatus;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Document;
use App\Models\Notice;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Show administrative overview statistics and recent activity across all modules.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'employees' => User::count(),
                'activeEmployees' => User::where('is_active', true)->count(),
                'departments' => Department::count(),
                'announcements' => Notice::count(),
                'publishedAnnouncements' => Notice::where('status', NoticeStatus::Published)->count(),
                'documents' => Document::count(),
            ],
            'recentEmployees' => User::with('department')->latest()->limit(5)->get(),
            'recentNotices' => Notice::with('author')->latest()->limit(5)->get(),
        ]);
    }
}
