<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = Setting::pluck('value', 'key');

        $news = News::query()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $announcements = Announcement::query()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()
            ->latest('id')
            ->get();

        $missions = collect(preg_split('/\r\n|\r|\n/', (string) $settings->get('mission', '')))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values();

        return view('home', [
            'settings' => $settings,
            'news' => $news,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'missions' => $missions,
            'stats' => [
                'publications' => Publication::count(),
                'researchers' => Researcher::count(),
                'programs' => StudyProgram::count(),
            ],
        ]);
    }
}
