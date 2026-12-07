<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Document;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the intranet dashboard with live figures from the database.
     */
    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'stats' => [
                'employees' => User::where('is_active', true)->count(),
                'announcements' => Notice::visible()->count(),
                'documents' => Document::count(),
                'departments' => Department::count(),
            ],
            'recentNotices' => Notice::visible()
                ->with('author:id,name')
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'recentDocuments' => Document::with('uploader:id,name')
                ->latest()
                ->limit(5)
                ->get(),
            'myNoticeCount' => $request->user()->notices()->count(),
        ]);
    }
}
