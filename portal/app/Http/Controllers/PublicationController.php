<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $year = trim((string) $request->query('year', ''));
        $type = trim((string) $request->query('type', ''));

        $query = Publication::query()
            ->with('researchers')
            ->orderByDesc('year')
            ->orderByDesc('id');

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $query) use ($like): void {
                $query->whereLike('title', $like)
                    ->orWhereLike('keywords', $like)
                    ->orWhereHas('researchers', function (Builder $query) use ($like): void {
                        $query->whereLike('name', $like);
                    });
            });
        }

        if ($year !== '' && $year !== 'Semua') {
            $query->where('year', (int) $year);
        }

        if ($type !== '' && $type !== 'Semua') {
            $query->where('type', $type);
        }

        $publications = $query->paginate(5)->withQueryString();

        $availableTypes = Publication::query()
            ->distinct()
            ->pluck('type')
            ->all();

        $types = collect(Publication::typeLabels())
            ->filter(fn (string $label, string $key) => in_array($key, $availableTypes, true))
            ->all();

        $years = Publication::query()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('publications.index', [
            'publications' => $publications,
            'years' => $years,
            'types' => $types,
            'filters' => [
                'q' => $search,
                'year' => $year,
                'type' => $type,
            ],
            'totalPublications' => Publication::count(),
            'totalResearchers' => Researcher::count(),
        ]);
    }

    public function show(Publication $publication): View
    {
        $publication->load('researchers');

        $citation = trim($publication->researchers->pluck('name')->join(', ').' ('.$publication->year.'). '.$publication->title.'.'.($publication->url ? ' '.$publication->url : ''));

        return view('publications.show', [
            'publication' => $publication,
            'citation' => $citation,
        ]);
    }
}
