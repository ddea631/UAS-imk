<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'publications' => Publication::count(),
            'researchers' => Researcher::count(),
            'studyPrograms' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        $recentPublications = Publication::query()
            ->with('researchers')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'counts' => $counts,
            'recentPublications' => $recentPublications,
        ]);
    }
}
