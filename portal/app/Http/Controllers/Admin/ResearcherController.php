<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResearcherRequest;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;

class ResearcherController extends Controller
{
    public function index(): View
    {
        $researchers = Researcher::query()
            ->with('studyProgram')
            ->withCount('publications')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.researchers.index', [
            'researchers' => $researchers,
        ]);
    }

    public function create(): View
    {
        return view('admin.researchers.create', [
            'studyPrograms' => $this->studyProgramOptions(),
        ]);
    }

    public function store(ResearcherRequest $request): RedirectResponse
    {
        Researcher::create($request->validated());

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil ditambahkan.');
    }

    public function edit(Researcher $researcher): View
    {
        return view('admin.researchers.edit', [
            'researcher' => $researcher,
            'studyPrograms' => $this->studyProgramOptions(),
        ]);
    }

    public function update(ResearcherRequest $request, Researcher $researcher): RedirectResponse
    {
        $researcher->update($request->validated());

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        $researcher->delete();

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil dihapus.');
    }

    /**
     * @return Collection<int, string>
     */
    private function studyProgramOptions(): Collection
    {
        return StudyProgram::query()
            ->orderBy('level')
            ->orderBy('name')
            ->pluck('name', 'id');
    }
}
