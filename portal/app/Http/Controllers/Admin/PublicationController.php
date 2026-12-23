<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PublicationRequest;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class PublicationController extends Controller
{
    public function index(): View
    {
        $publications = Publication::query()
            ->with('researchers')
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.publications.index', [
            'publications' => $publications,
        ]);
    }

    public function create(): View
    {
        return view('admin.publications.create', [
            'researchers' => $this->researcherOptions(),
            'selectedResearchers' => collect(old('researchers', []))->map(fn ($id) => (int) $id)->all(),
        ]);
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $researcherIds = Arr::pull($data, 'researchers');

        $publication = Publication::create($data);
        $publication->researchers()->sync($researcherIds);

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication): View
    {
        $publication->load('researchers');

        return view('admin.publications.edit', [
            'publication' => $publication,
            'researchers' => $this->researcherOptions(),
            'selectedResearchers' => collect(old('researchers', $publication->researchers->pluck('id')->all()))
                ->map(fn ($id) => (int) $id)
                ->all(),
        ]);
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $request->validated();
        $researcherIds = Arr::pull($data, 'researchers');

        $publication->update($data);
        $publication->researchers()->sync($researcherIds);

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil dihapus.');
    }

    private function researcherOptions(): Collection
    {
        return Researcher::query()
            ->orderBy('name')
            ->get(['id', 'name', 'expertise']);
    }
}
