<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = News::query()
            ->latest('published_at')
            ->latest('id');

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function ($query) use ($like): void {
                $query->whereLike('title', $like)
                    ->orWhereLike('content', $like);
            });
        }

        $news = $query->paginate(6)->withQueryString();
        $featured = $news->currentPage() === 1 ? $news->getCollection()->first() : null;
        $items = $featured
            ? $news->getCollection()->slice(1)->values()
            : $news->getCollection();

        return view('news.index', [
            'news' => $news,
            'featured' => $featured,
            'items' => $items,
            'search' => $search,
        ]);
    }

    public function show(News $news): View
    {
        $relatedNews = News::query()
            ->whereKeyNot($news->getKey())
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
