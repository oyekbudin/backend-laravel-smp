<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AdminsCon;
use App\Http\Controllers\SiswaCon;
use App\Http\Controllers\AbsensiCon;
use App\Http\Controllers\BeritaCon;
use App\Http\Controllers\KaldikCon;
use App\Http\Controllers\ApiSiswaCon;
use App\Models\Absensis;
use Illuminate\Http\Request;   
use App\Models\Siswas;
use App\Models\Admins;
use App\Models\Beritas;
use App\Models\Kaldik;
//use App\Models\Absensis;

Route::middleware('auth')->group(function () {
/* dashboard 
Route::get('/_dashboard', function () {
    return view('dashhome');
}); */

Route::get('/_dashboard', function () {
    $totalSiswa    = Siswas::count();
    $totalBerita   = Beritas::count();
    $totalPengguna = Admins::count();
    $totalAbsensi  = Absensis::count();

    return view('dashhome', compact(
        'totalSiswa',
        'totalBerita',
        'totalPengguna',
        'totalAbsensi'
    ));
});

//routes Admin
Route::get('/admins', [AdminsCon::class, 'index']);
Route::post('/admin/tambahadmin', [AdminsCon::class, 'tambahadmin'])->name('admin.tambahadmin'); 
Route::get('/admin/{id}/edit', [AdminsCon::class, 'edit'])->name('admin.edit');
Route::delete('/admin/{id}', [AdminsCon::class, 'destroy'])->name('admin.destroy'); 
Route::put('/admin/{id}', [AdminsCon::class, 'update'])->name('admin.update');

//routes Siswa
Route::get('/siswa', [SiswaCon::class, 'index']);
Route::post('/siswa/tambahsiswa', [SiswaCon::class, 'tambahsiswa'])->name('siswa.tambahsiswa'); 
Route::get('/siswa/{id}/edit', [SiswaCon::class, 'edit'])->name('siswa.edit');
Route::delete('/siswa/{id}', [SiswaCon::class, 'destroy'])->name('siswa.destroy'); 
Route::put('/siswa/{id}', [SiswaCon::class, 'update'])->name('siswa.update');

//routes Absensi
Route::get('/absensi', [AbsensiCon::class, 'index']);
Route::get('/modestandby', [AbsensiCon::class, 'standby']);
Route::post('/absensi/tambahabsensi', [AbsensiCon::class, 'tambahabsensi'])->name('absensi.tambahabsensi'); 
Route::get('/absensi/{id}/edit', [AbsensiCon::class, 'edit'])->name('absensi.edit');
Route::delete('/absensi/{id}', [AbsensiCon::class, 'destroy'])->name('absensi.destroy'); 
Route::put('/absensi/{id}', [AbsensiCon::class, 'update'])->name('absensi.update');
Route::post('/api/tambah-absensi', function (Request $request) {
    $idSiswa = $request->input('id_siswa');   // atau $request->get('id_siswa')
    Absensis::create([
        'id_siswa' => $idSiswa,
        'waktu'    => now(),
    ]);

    return response()->json(['status' => 'success']);
});
// routes/web.php
Route::get('/absensi/terbaru', [AbsensiCon::class, 'getTerbaru']);


// routes berita

Route::get('/berita', [BeritaCon::class, 'index']);
Route::post('/berita/tambahberita', [BeritaCon::class, 'tambahberita'])->name('berita.tambahberita'); 
Route::get('/berita/{id}/edit', [BeritaCon::class, 'edit'])->name('berita.edit');
Route::delete('/berita/{id}', [BeritaCon::class, 'destroy'])->name('berita.destroy'); 
Route::put('/berita/{id}', [BeritaCon::class, 'update'])->name('berita.update');

Route::post('/upload-image', [BeritaCon::class, 'uploadImage'])->name('upload.image');


// KaldikCon
Route::get('/kaldik', [KaldikCon::class, 'index']);
Route::post('/kaldik/tambahkaldik', [KaldikCon::class, 'tambahkaldik'])->name('kaldik.tambahkaldik'); 
Route::get('/kaldik/{id}/edit', [KaldikCon::class, 'edit'])->name('kaldik.edit');
Route::delete('/kaldik/{id}', [KaldikCon::class, 'destroy'])->name('kaldik.destroy'); 
Route::put('/kaldik/{id}', [KaldikCon::class, 'update'])->name('kaldik.update');

// KaldikCon Plang
Route::get('/plang', [KaldikCon::class, 'plang']);
Route::post('/plang/tambahplang', [KaldikCon::class, 'tambahplang'])->name('kaldik.tambahplang'); 
Route::get('/plang/{id}/edit', [KaldikCon::class, 'editplang'])->name('kaldik.editplang');
Route::delete('/plang/{id}', [KaldikCon::class, 'destroyplang'])->name('kaldik.destroyplang'); 
Route::put('/plang/{id}', [KaldikCon::class, 'updateplang'])->name('kaldik.updateplang');

// KaldikCon Jadwal
Route::get('/jadwal', [KaldikCon::class, 'jadwal'])->name('jadwal');
Route::get('/tambahguru', [KaldikCon::class, 'tambahguru']);
Route::post('/saveguru', [KaldikCon::class, 'saveguru'])->name('saveguru');

Route::get('/tambahpelajaran/{id}', [KaldikCon::class, 'tambahpelajaran']);
Route::post('/savepelajaran', [KaldikCon::class, 'savepelajaran'])->name('savepelajaran');
Route::delete('/pelajaran/{id}', [KaldikCon::class, 'destroypelajaran'])->name('kaldik.destroypelajaran'); 

Route::get('/tambahmapel', [KaldikCon::class, 'tambahmapel']);
Route::post('/savemapel', [KaldikCon::class, 'savemapel'])->name('savemapel');

Route::get('/mappingjadwal', [KaldikCon::class, 'mappingjadwal'])->name('mappingjadwal');

});

//frontpage
Route::get('/_galeri', [BeritaCon::class, 'galeri']);
Route::get('/_berita', [BeritaCon::class, 'katalog']);
Route::get('/berita/{slug}', [BeritaCon::class, 'show'])->name('show');

/*Route::get('/', function () {
    return view('home');
});*/
Route::get('/', [BeritaCon::class, 'home']);

Route::get('/profil', function () {
    return view('about');
});

Route::get('/_login', function () {
    return view('login');
})->name('_login');

Route::post('/login', [AdminsCon::class, 'login']);
Route::get('/logout', [AdminsCon::class, 'logout']);


Route::get('/dbtest', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        return view('dbtest', ['status' => "Terkoneksi ke database: $dbName"]);
    } catch (\Exception $e) {
        return view('dbtest', ['status' => "Gagal terkoneksi: " . $e->getMessage()]);
    }
});
Route::get('/visi-misi', function () {
    return view('visimisi');
});
Route::get('/_sejarah', function () {
    return view('sejarah');
});
Route::get('/_jadwal', function () {
    return view('jadwal');
});
Route::get('/_struktur', function () {
    return view('strukturorg');
});
Route::get('/_kepalasekolah', function () {
    return view('kepalasekolah');
});
 Route::get('/ekstra-kurikuler', function () {
    return view('ekstrakurikuler');
});
Route::get('/hai', function () {
    return view('show');
});

use App\Http\Controllers\AuthController;

//Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
//Route::post('/login', [AuthController::class, 'login']);
//Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
/*
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
*/

use App\Http\Controllers\ImageController;

Route::post('/upload-image', [ImageController::class, 'upload'])->name('upload.image');

// di routes/web.php
/*use App\Http\Controllers\RfidController;

Route::post('/rfid', [RfidController::class, 'store'])
     ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
     
    */ 
//api siswa
Route::get('/apisiswa', [ApiSiswaCon::class, 'index']);

Route::get('/test', function () {
    return response()->json([
        "status" => "api hidup"
    ]);
});
