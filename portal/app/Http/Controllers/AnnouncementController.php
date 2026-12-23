<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = Announcement::query()
            ->latest('published_at')
            ->latest('id');

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function ($query) use ($like): void {
                $query->whereLike('title', $like)
                    ->orWhereLike('content', $like);
            });
        }

        $announcements = $query->paginate(6)->withQueryString();
        $featured = $announcements->currentPage() === 1 ? $announcements->getCollection()->first() : null;
        $items = $featured
            ? $announcements->getCollection()->slice(1)->values()
            : $announcements->getCollection();

        return view('announcements.index', [
            'announcements' => $announcements,
            'featured' => $featured,
            'items' => $items,
            'search' => $search,
        ]);
    }

    public function show(Announcement $announcement): View
    {
        $otherAnnouncements = Announcement::query()
            ->whereKeyNot($announcement->getKey())
            ->latest('published_at')
            ->latest('id')
            ->take(4)
            ->get();

        return view('announcements.show', [
            'announcement' => $announcement,
            'otherAnnouncements' => $otherAnnouncements,
        ]);
    }
}
