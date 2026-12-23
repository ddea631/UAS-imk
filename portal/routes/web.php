<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\ResearcherController as AdminResearcherController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ResearcherController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::resource('berita', NewsController::class)
    ->parameters(['berita' => 'news'])
    ->names([
        'index' => 'news.index',
        'show' => 'news.show',
    ])
    ->only(['index', 'show']);

Route::resource('pengumuman', AnnouncementController::class)
    ->parameters(['pengumuman' => 'announcement'])
    ->names([
        'index' => 'announcements.index',
        'show' => 'announcements.show',
    ])
    ->only(['index', 'show']);

Route::resource('riset-publikasi', PublicationController::class)
    ->parameters(['riset-publikasi' => 'publication'])
    ->names([
        'index' => 'publications.index',
        'show' => 'publications.show',
    ])
    ->only(['index', 'show']);

Route::resource('dosen', ResearcherController::class)
    ->parameters(['dosen' => 'researcher'])
    ->names([
        'show' => 'researchers.show',
    ])
    ->only(['show']);

Route::get('admin/login', [LoginController::class, 'create'])->name('login');
Route::post('admin/login', [LoginController::class, 'store'])
    ->middleware('throttle:login')
    ->name('admin.login.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('auth')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('berita', AdminNewsController::class)
            ->parameters(['berita' => 'news'])
            ->names('news')
            ->except('show');

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements')
            ->except('show');

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->parameters(['program-studi' => 'studyProgram'])
            ->names('study-programs')
            ->except('show');

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities')
            ->except('show');

        Route::resource('dosen', AdminResearcherController::class)
            ->parameters(['dosen' => 'researcher'])
            ->names('researchers')
            ->except('show');

        Route::resource('publikasi', AdminPublicationController::class)
            ->parameters(['publikasi' => 'publication'])
            ->names('publications')
            ->except('show');
    });
});
