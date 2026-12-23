<?php

namespace App\Http\Controllers;

use App\Models\Researcher;
use Illuminate\Contracts\View\View;

class ResearcherController extends Controller
{
    public function show(Researcher $researcher): View
    {
        $researcher->load([
            'studyProgram',
            'publications' => fn ($query) => $query->orderByDesc('year')->orderByDesc('id'),
        ]);

        $publications = $researcher->publications;
        $expertise = collect(explode(',', (string) $researcher->expertise))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values();

        return view('researchers.show', [
            'researcher' => $researcher,
            'publications' => $publications,
            'expertise' => $expertise,
            'counts' => [
                'total' => $publications->count(),
                'jurnal' => $publications->where('type', 'jurnal')->count(),
                'prosiding' => $publications->where('type', 'prosiding')->count(),
                'buku' => $publications->where('type', 'buku')->count(),
            ],
        ]);
    }
}
