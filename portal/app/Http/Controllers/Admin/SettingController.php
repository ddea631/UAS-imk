<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * @var array<int, string>
     */
    private array $keys = [
        'hero_title',
        'hero_subtitle',
        'rector_welcome',
        'vision',
        'mission',
    ];

    public function edit(): View
    {
        $settings = Setting::query()
            ->whereIn('key', $this->keys)
            ->pluck('value', 'key');

        return view('admin.settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            foreach ($data as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value],
                );
            }
        });

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Teks beranda berhasil diperbarui.');
    }
}
