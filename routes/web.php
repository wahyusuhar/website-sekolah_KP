<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/sejarah', function () {
    return view('sejarah');
});

Route::get('/visi-misi', [App\Http\Controllers\AdminController::class, 'showVisionMission']);

Route::get('/sarana-prasarana', function () {
    return view('sarana-prasarana');
});

Route::get('/struktur-organisasi', [App\Http\Controllers\AdminController::class, 'showOrganizationStructure']);

Route::get('/kurikulum', function () {
    return view('kurikulum');
});

Route::get('/laporan-hasil-belajar', function () {
    return view('laporan-hasil-belajar');
});

Route::get('/portal-orang-tua', function () {
    return view('portal-orang-tua');
});

Route::get('/jadwal-pelajaran', function () {
    return view('jadwal-pelajaran');
});

Route::get('/program-unggulan', function () {
    return view('program-unggulan');
});

Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
});

Route::get('/kalender-akademik', [App\Http\Controllers\AdminController::class, 'showAcademicCalendar']);

Route::get('/galeri', [App\Http\Controllers\AdminController::class, 'showGalleries']);

Route::get('/ppdb', function () {
    return view('ppdb');
});

Route::get('/kegiatan', [App\Http\Controllers\AdminController::class, 'showActivities']);

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    // For now just flash a success message. In real app we'd send email or store message.
    return redirect('/contact')->with('success', 'Pesan Anda telah terkirim. Terima kasih.');
});

// Halaman Pengumuman
Route::get('/pengumuman', [App\Http\Controllers\AdminController::class, 'showAnnouncements']);

// Admin Routes
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function () {
    // Simple redirect to dashboard (no authentication for demo)
    return redirect()->route('admin.dashboard');
})->name('admin.login.post');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/vision-mission', [AdminController::class, 'visionMission'])->name('admin.vision-mission');
Route::put('/admin/vision-mission', [AdminController::class, 'updateVisionMission'])->name('admin.vision-mission.update');

// Academic Calendar Admin Routes
Route::get('/admin/academic-calendar', [AdminController::class, 'academicCalendar'])->name('admin.academic-calendar');
Route::post('/admin/academic-calendar', [AdminController::class, 'storeAcademicCalendar'])->name('admin.academic-calendar.store');
Route::put('/admin/academic-calendar/{id}', [AdminController::class, 'updateAcademicCalendar'])->name('admin.academic-calendar.update');
Route::delete('/admin/academic-calendar/{id}', [AdminController::class, 'deleteAcademicCalendar'])->name('admin.academic-calendar.delete');

// Announcements Admin Routes
Route::get('/admin/announcements', [AdminController::class, 'announcements'])->name('admin.announcements');
Route::post('/admin/announcements', [AdminController::class, 'storeAnnouncement'])->name('admin.announcements.store');
Route::put('/admin/announcements/{id}', [AdminController::class, 'updateAnnouncement'])->name('admin.announcements.update');
Route::delete('/admin/announcements/{id}', [AdminController::class, 'deleteAnnouncement'])->name('admin.announcements.delete');

// Galleries Admin Routes
Route::get('/admin/galleries', [AdminController::class, 'galleries'])->name('admin.galleries');
Route::post('/admin/galleries', [AdminController::class, 'storeGallery'])->name('admin.galleries.store');
Route::put('/admin/galleries/{id}', [AdminController::class, 'updateGallery'])->name('admin.galleries.update');
Route::delete('/admin/galleries/{id}', [AdminController::class, 'deleteGallery'])->name('admin.galleries.delete');

// Activities Admin Routes
Route::get('/admin/activities', [AdminController::class, 'activities'])->name('admin.activities');
Route::post('/admin/activities', [AdminController::class, 'storeActivity'])->name('admin.activities.store');
Route::put('/admin/activities/{id}', [AdminController::class, 'updateActivity'])->name('admin.activities.update');
Route::delete('/admin/activities/{id}', [AdminController::class, 'deleteActivity'])->name('admin.activities.delete');

// Organization Structure Admin Routes
Route::get('/admin/organization-structure', [AdminController::class, 'organizationStructure'])->name('admin.organization-structure');
Route::post('/admin/organization-structure', [AdminController::class, 'storeOrganizationStructure'])->name('admin.organization-structure.store');
Route::put('/admin/organization-structure/{id}', [AdminController::class, 'updateOrganizationStructure'])->name('admin.organization-structure.update');
Route::delete('/admin/organization-structure/{id}', [AdminController::class, 'deleteOrganizationStructure'])->name('admin.organization-structure.delete');
