<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DataPendidikController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\kelasController;
use App\Http\Controllers\ManajemenAkademikController;
use App\Http\Controllers\GuruController; 
use App\Http\Controllers\MateriGuruController; 
use App\Http\Controllers\TugasGuruController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\SiswaMateriController;
use App\Http\Controllers\SiswaTugasController;
use App\Http\Controllers\SiswaNilaiController;
use App\Http\Controllers\GuruNilaiController;
use App\Http\Controllers\GuruMeetingController;
use App\Http\Controllers\SiswaMeetingController;
use App\Http\Controllers\AbsensiMeetingController;
use App\Http\Controllers\ForumGuruController;
use App\Http\Controllers\SiswaForumController;
use App\Http\Controllers\ProfileSiswaController;
use App\Http\Controllers\ProfileGuruController;

Route::get('/', function () {
    return redirect('/login');
});

//dashboard admin
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

//menu data pendidik
Route::get('/admin/datapendidik', [DataPendidikController::class, 'index'])->name('datapendidik.index');
Route::get('/admin/datapendidik/create', [DataPendidikController::class,'create'])->name('datapendidik.create');
Route::post('/admin/datapendidik/store', [DataPendidikController::class,'store'])->name('datapendidik.store');
Route::put('/admin/datapendidik/update/{id}', [DataPendidikController::class,'update'])->name('datapendidik.update');
Route::delete('/admin/datapendidik/delete/{id}', [DataPendidikController::class,'destroy'])->name('datapendidik.destroy');

//menu mata pelajaran
Route::get('/admin/matapelajaran', [MataPelajaranController::class, 'index'])->name('mapel.index');
Route::post('/admin/matapelajaran', [MataPelajaranController::class, 'store'])->name('mapel.store');
Route::put('/admin/matapelajaran/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
Route::delete('/admin/matapelajaran/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

//menu kelas dan jurusan
Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');
//menampilkan dan import halaman siswa
Route::get('/kelas/{id}/siswa', [KelasController::class, 'siswa'])->name('kelas.siswa');
Route::post('/kelas/{id}/import', [KelasController::class, 'importSiswa'])->name('kelas.import');

//menu manajemen akademik
Route::get('/manajemen-akademik', [ManajemenAkademikController::class, 'index'])->name('manajemen.index');
Route::post('/manajemen-akademik', [ManajemenAkademikController::class, 'store'])->name('manajemen.store');
Route::put('/manajemen-akademik/{id}', [ManajemenAkademikController::class, 'update'])->name('manajemen.update');
Route::delete('/manajemen-akademik/{id}', [ManajemenAkademikController::class, 'destroy'])->name('manajemen.destroy');

//LOGIN ALL ROLE
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']); 
Route::post('/logout', [AuthController::class, 'logout']);

//MIDDLEWARE ROLE AKSES 
Route::middleware(['role:admin'])->group(function () {
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');});

Route::middleware(['role:guru'])->group(function () {
Route::get('/guru/dashboard', function () { return view('guru.dashboard');})->name('guru.dashboard');
});

Route::middleware(['role:siswa'])->group(function () {
    Route::get('/siswa', [SiswaDashboardController::class, 'index'])
        ->name('siswa.dashboard');
});
//DASHBOARD GURU
Route::middleware(['auth'])->group(function () {
Route::get('/guru/dashboard', [App\Http\Controllers\GuruController::class, 'dashboard'])
        ->name('guru.dashboard'); });
//detail siswa perkrlas didashboard 
Route::get('/guru/siswa/{id_kelas}', [GuruController::class, 'siswaPerKelas'])
    ->name('guru.siswa.kelas');
//materi oleh guru
Route::middleware(['auth'])->group(function () {

    Route::get('/guru/materi', [MateriGuruController::class, 'index'])
        ->name('guru.materi.index');

    Route::get('/guru/materi/create', [MateriGuruController::class, 'create'])
        ->name('guru.materi.create');

    Route::post('/guru/materi/store', [MateriGuruController::class, 'store'])
        ->name('guru.materi.store');
    //MENAMPILKAN MATERI
    Route::get('/guru/materi/{id}', [MateriGuruController::class, 'show'])
    ->name('guru.materi.show');
   //MENGEDIT MATERI
   Route::get('/guru/materi/{id}/edit', [MateriGuruController::class, 'edit'])
    ->name('guru.materi.edit');

    Route::put('/guru/materi/{id}', [MateriGuruController::class, 'update'])
    ->name('guru.materi.update');

    Route::delete('/guru/materi/{id}', [MateriGuruController::class, 'destroy'])
    ->name('guru.materi.destroy');

    //TUGAS DAN KUIS 
    Route::middleware(['auth'])->group(function () {

        Route::get('/guru/tugas', [TugasGuruController::class, 'index'])
            ->name('guru.tugas.index');
    
        Route::post('/guru/tugas/store', [TugasGuruController::class, 'store'])
            ->name('guru.tugas.store');
        Route::delete('/guru/tugas/{id}', [TugasGuruController::class, 'destroy'])->name('guru.tugas.destroy');

        Route::get('/guru/tugas/{id}', [TugasGuruController::class, 'show'])->name('guru.tugas.show');
        Route::get('/guru/mapel-by-kelas/{id}', [TugasGuruController::class, 'getMapelByKelas']);
        //MEMBUAT TUGAS DI HALAMAN TUGAS
        Route::get('/tugas/{id}/soal', [TugasGuruController::class,'soal'])
        ->name('guru.tugas.soal');

    Route::post('/tugas/{id}/soal', [TugasGuruController::class,'simpanSoal'])
        ->name('guru.tugas.soal.store');

    Route::post('/tugas/{id}/publish', [TugasGuruController::class,'publish'])
        ->name('guru.tugas.publish');

        //edit soal status publish dan draft
    Route::get('/guru/tugas/{id}/edit', [TugasGuruController::class, 'edit'])->name('guru.tugas.edit');
    Route::post('/guru/tugas/{id}/update', [TugasGuruController::class, 'update'])->name('guru.tugas.update');
        //digunakan untuk upload soal gambar di public 
    Route::post('/upload-image', [TugasGuruController::class, 'uploadImage'])->name('upload.image');
    });

    //MENU NILAI OLEH GURU MENGINPUTKAN NILAI SISWA
    Route::get('/nilai', [GuruNilaiController::class, 'index'])->name('guru.nilai.index');

    // list siswayang mengerjakan
    Route::get('/nilai/{id}', [GuruNilaiController::class, 'show'])
        ->name('guru.nilai.show');

    // halaman input nilai essay 
    Route::get('/nilai/jawaban/{id}/input', [GuruNilaiController::class, 'formNilai'])
        ->name('guru.nilai.form');

    // simpan nilai untuk siswa
    Route::post('/nilai/jawaban/{id}/input', [GuruNilaiController::class, 'simpanNilai'])
        ->name('guru.nilai.simpan');

    // detail jawaban dari siswa
    Route::get('/nilai/jawaban/{id}/detail', [GuruNilaiController::class, 'detail'])
        ->name('guru.nilai.detail');

    //rekap nilai siswa ditombol detail nilai
    Route::get('/guru/nilai/rekap/{id}', [GuruNilaiController::class, 'rekap'])
        ->name('guru.nilai.rekap');

    // 🔥 EXPORT NILAI
    Route::get('/guru/nilai/export/excel/{id_tugas}', [GuruNilaiController::class, 'exportExcel'])
     ->name('guru.nilai.export.excel');

    Route::get('/guru/nilai/export/pdf/{id_tugas}', [GuruNilaiController::class, 'exportPdf'])
    ->name('guru.nilai.export.pdf');


    //MENU MEETING INTEGRASI JITSI MEET
    Route::prefix('guru')->middleware(['auth'])->group(function () {
    Route::get('/meeting', [GuruMeetingController::class, 'index'])->name('guru.meeting.index');
    });

    Route::get('/meeting/create', [GuruMeetingController::class, 'create'])
    ->name('guru.meeting.create');

    Route::post('/meeting/store', [GuruMeetingController::class, 'store'])
    ->name('guru.meeting.store');

    Route::get('/meeting/{id}/join', [GuruMeetingController::class, 'join'])
    ->name('guru.meeting.join');

    Route::get('/meeting/{id}/status', [GuruMeetingController::class, 'updateStatus'])
    ->name('guru.meeting.status');
    
    Route::get('/guru/meeting/mapel/{id_kelas}', [GuruMeetingController::class, 'getMapel']);
    
    Route::delete('/guru/meeting/{id}', [GuruMeetingController::class, 'destroy'])
    ->name('guru.meeting.destroy');
    //tampilan rekap absensi siswa join meeting
    Route::get('/meeting/absensi/{id}', [GuruMeetingController::class, 'absensi'])
    ->name('guru.meeting.absensi');


    //MENU FORUM DISKUSI GURU 
    Route::get('/forum', [ForumGuruController::class, 'index'])
    ->name('guru.forum.index');

    Route::get('/forum/create', [ForumGuruController::class, 'create'])
    ->name('guru.forum.create');

    Route::post('/forum/store', [ForumGuruController::class, 'store'])
    ->name('guru.forum.store');

    Route::get('/forum/{id}', [ForumGuruController::class, 'show'])
    ->name('guru.forum.show');
    //KIRIM PESAN
    Route::post('/forum/send', [ForumGuruController::class, 'sendMessage'])
    ->name('guru.forum.send');
    // HAPUS FORUM
    Route::delete('/forum/{id}', [ForumGuruController::class, 'destroy'])
    ->name('guru.forum.destroy');
    // 🔄 AJAX MAPEL BERDASARKAN KELAS
    Route::get('/forum/mapel/{id_kelas}', [ForumGuruController::class, 'getMapel'])
    ->name('guru.forum.mapel');
    Route::post('/guru/forum/like/{id}', [ForumGuruController::class, 'toggleLike'])
    ->name('guru.forum.like');

    //guru upload foto profil
    Route::post('/guru/profile/upload', [ProfileGuruController::class, 'upload'])
    ->name('guru.profile.upload');
    });






    //DAHBOARD DAN MENU SISWA 
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])
    ->name('siswa.dashboard');

    //MATERI UNTUK SISWA 
    Route::middleware(['auth'])->group(function () {

        Route::prefix('siswa')->group(function () {
    
            Route::get('/materi', [App\Http\Controllers\SiswaMateriController::class, 'index'])
                ->name('siswa.materi.index');
    
            Route::get('/materi/{id}', [App\Http\Controllers\SiswaMateriController::class, 'show'])
                ->name('siswa.materi.show');
    
            Route::get('/materi/{id}/download', [App\Http\Controllers\SiswaMateriController::class, 'download'])
                ->name('siswa.materi.download');

                Route::get('/siswa/materi/{id}/preview', [SiswaMateriController::class, 'preview'])
    ->name('siswa.materi.preview');

        });


        //MENU TUGAS UNTUK SISWA
    Route::get('siswa/tugas', [SiswaTugasController::class, 'index'])
    ->name('siswa.tugas.index');
    Route::get('/siswa/tugas/{id}', [SiswaTugasController::class, 'show'])
    ->name('siswa.tugas.kerjakan');
    Route::post('/siswa/tugas/{id}/submit', [SiswaTugasController::class, 'submit'])
    ->name('siswa.tugas.submit');
    Route::get('/siswa/tugas/{id}/detail', [SiswaTugasController::class, 'detail'])
    ->name('siswa.tugas.detail');

    //MENU NILAI MEMNAMPILKAN UNTUK SISWA
    Route::get('/siswa/nilai', [SiswaNilaiController::class, 'index'])
    ->name('siswa.nilai.index');

    //MENU MEETING SISWA YANG DIBUAT OLEH GURU
    Route::get('/meeting', [SiswaMeetingController::class, 'index'])
    ->name('siswa.meeting.index');
    Route::get('/meeting/join/{id}', [SiswaMeetingController::class, 'join'])
    ->name('siswa.meeting.join');
     });

     //MEETING ABSENSI UNTUK SISWA
     Route::middleware(['auth'])->group(function () {

        Route::post('/absensi/join', [AbsensiMeetingController::class, 'join'])
            ->name('absensi.join');
    
        Route::post('/absensi/leave', [AbsensiMeetingController::class, 'leave'])
            ->name('absensi.leave');

    //MENU FORUM DISKUSI SISWA 
Route::get('/siswa/forum', [SiswaForumController::class, 'index'])
    ->name('siswa.forum.index');

Route::post('/siswa/forum/store', [SiswaForumController::class, 'store'])
    ->name('siswa.forum.store');

Route::get('/siswa/forum/{id}', [SiswaForumController::class, 'show'])
    ->name('siswa.forum.show');

Route::post('/siswa/forum/send', [SiswaForumController::class, 'sendMessage'])
    ->name('siswa.forum.send');
    Route::get('/siswa/forum/messages/{forum}', [SiswaForumController::class, 'getMessages'])
    ->name('siswa.forum.messages');
    Route::delete('/siswa/forum/message/{id}', [SiswaForumController::class, 'deleteMessage'])
    ->name('siswa.forum.deleteMessage');
    
    Route::delete('/siswa/forum/{id}', [SiswaForumController::class, 'destroy'])
    ->name('siswa.forum.destroy');

    Route::post('/siswa/forum/{id}/like', [SiswaForumController::class, 'like'])
    ->name('siswa.forum.like');

//profil siswa didashboard
Route::post('/siswa/profile/upload', [ProfileSiswaController::class, 'upload'])
    ->name('siswa.profile.upload');
    });