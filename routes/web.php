<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\RootCauseController;
use App\Http\Controllers\Web\RiskReviewController;
use App\Http\Controllers\Web\ObjectiveController;
use App\Http\Controllers\Web\RiskController;
use App\Http\Controllers\Web\RiskControlController;
use App\Http\Controllers\Web\RiskAssessmentController;
use App\Http\Controllers\Web\RiskEventController;
use App\Http\Controllers\Web\PositionController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\RiskMonitoringListController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('pages.dashboard.beranda');
});

Route::get('/beranda', function () {
    return view('pages.dashboard.beranda');
});

Route::get('/laporan-risiko', function () {
    return view('pages.dashboard.laporan-risiko');
});

Route::get('/penilaian-mandiri', function () {
    return view('pages.dashboard.penilaian-mandiri');
});

Route::post('/logout', function () {
    return "Logout process (dummy)";
})->name('logout.process');

//================
//  Auth
//================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    //================================================================================
    //============================= JABATAN / POSITION ===============================
    //================================================================================
    Route::get('/jabatan', [PositionController::class, 'index']);
    Route::get('/jabatan/tambah', [PositionController::class, 'create']);
    Route::post('/jabatan', [PositionController::class, 'store']);
    Route::get('/jabatan/{id}', [PositionController::class, 'index']);
    Route::get('/jabatan/{id}/ubah', [PositionController::class, 'edit']);
    Route::put('/jabatan/{id}', [PositionController::class, 'update']);
    Route::delete('/jabatan/{id}/hapus', [PositionController::class, 'destroy']);

    //================================================================================
    //============================= PENGGUNA / USER ===============================
    //================================================================================
    Route::get('/pengguna', [UserController::class, 'index']);
    Route::get('/pengguna/tambah', [UserController::class, 'create']);
    Route::post('/pengguna', [UserController::class, 'store']);
    Route::get('/pengguna/{id}', [UserController::class, 'index']);
    Route::get('/pengguna/{id}/ubah', [UserController::class, 'edit']);
    Route::put('/pengguna/{id}', [UserController::class, 'update']);
    Route::delete('/pengguna/{id}/hapus', [UserController::class, 'destroy']);

    //================================================================================
    //============================= SASARAN / OBJECTIVE ===============================
    //================================================================================
    Route::get('/sasaran', [ObjectiveController::class, 'index']);
    Route::get('/sasaran/tambah', [ObjectiveController::class, 'create']);
    Route::post('/sasaran', [ObjectiveController::class, 'store']);
    Route::get('/sasaran/{id}', [ObjectiveController::class, 'index']);
    Route::get('/sasaran/{id}/ubah', [ObjectiveController::class, 'edit']);
    Route::put('/sasaran/{id}', [ObjectiveController::class, 'update']);
    Route::delete('/sasaran/{id}/hapus', [ObjectiveController::class, 'destroy']);

    //================================================================================
    //============================= RISIKO / RISK ===============================
    //================================================================================
    Route::get('/risiko', [RiskController::class, 'index']);
    Route::get('/risiko/tambah', [RiskController::class, 'create']);
    Route::post('/risiko', [RiskController::class, 'store']);
    Route::get('/risiko/{id}', [RiskController::class, 'index']);
    Route::get('/risiko/{id}/ubah', [RiskController::class, 'edit']);
    Route::put('/risiko/{id}', [RiskController::class, 'update']);
    Route::delete('/risiko/{id}/hapus', [RiskController::class, 'destroy']);

    //================================================================================
    //============================= AKAR PENYEBAB / ROOT CAUSE ===============================
    //================================================================================
    Route::get('/akar-penyebab/{risk}', [RootCauseController::class, 'index']);
    Route::get('/akar-penyebab/{risk}/tambah', [RootCauseController::class, 'create']);
    Route::post('/akar-penyebab/{risk}', [RootCauseController::class, 'store']);
    Route::get('/akar-penyebab/{id}/ubah', [RootCauseController::class, 'edit']);
    Route::put('/akar-penyebab/{id}', [RootCauseController::class, 'update']);
    Route::delete('/akar-penyebab/{id}/hapus', [RootCauseController::class, 'destroy']);

    //================================================================================
    //============================= PENGENDALIAN RISIKO / RISK CONTROL ===============================
    //================================================================================
    Route::get('/pengendalian-risiko/{risk}', [RiskControlController::class, 'index']);
    Route::get('/pengendalian-risiko/{risk}/tambah', [RiskControlController::class, 'create']);
    Route::post('/pengendalian-risiko/{risk}', [RiskControlController::class, 'store']);
    Route::get('/pengendalian-risiko/{id}/ubah', [RiskControlController::class, 'edit']);
    Route::put('/pengendalian-risiko/{id}', [RiskControlController::class, 'update']);
    Route::delete('/pengendalian-risiko/{id}/hapus', [RiskControlController::class, 'destroy']);

    //================================================================================
    //============================= PENILAIAN RISIKO / RISK ASSESSMENT ===============================
    //================================================================================
    Route::get('/penilaian-risiko/{id}/ubah', [RiskAssessmentController::class, 'edit']);
    Route::put('/penilaian-risiko/{id}', [RiskAssessmentController::class, 'update']);
    Route::get('/penilaian-risiko/{risk}', [RiskAssessmentController::class, 'index']);
    Route::get('/penilaian-risiko/{risk}/tambah', [RiskAssessmentController::class, 'create']);
    Route::post('/penilaian-risiko/{risk}', [RiskAssessmentController::class, 'store']);
    Route::delete('/penilaian-risiko/{id}/hapus', [RiskAssessmentController::class, 'destroy']);

    //================================================================================
    //============================= KEJADIAN RISIKO / RISK EVENT ===============================
    //================================================================================
    Route::put('/kejadian-risiko/{id}', [RiskEventController::class, 'update']);
    Route::get('/kejadian-risiko', [RiskEventController::class, 'index']);
    Route::get('/kejadian-risiko/tambah', [RiskEventController::class, 'create']);
    Route::post('/kejadian-risiko', [RiskEventController::class, 'store']);
    Route::get('/kejadian-risiko/{id}', [RiskEventController::class, 'index']);
    Route::get('/kejadian-risiko/{id}/ubah', [RiskEventController::class, 'edit']);
    Route::delete('/kejadian-risiko/{id}/hapus', [RiskEventController::class, 'destroy']);

    //================================================================================
    //============================= TINJAUAN RISIKO / RISK REVIEW ===============================
    //================================================================================
    Route::put('/tinjauan-risiko/{id}', [RiskReviewController::class, 'update']);
    Route::get('/tinjauan-risiko', [RiskReviewController::class, 'index']);
    Route::get('/tinjauan-risiko/tambah', [RiskReviewController::class, 'create']);
    Route::post('/tinjauan-risiko', [RiskReviewController::class, 'store']);
    Route::get('/tinjauan-risiko/{id}', [RiskReviewController::class, 'index']);
    Route::get('/tinjauan-risiko/{id}/ubah', [RiskReviewController::class, 'edit']);
    Route::delete('/tinjauan-risiko/{id}/hapus', [RiskReviewController::class, 'destroy']);

    //================================================================================
    //============================= DAFTAR PEMANTAUAN ===============================
    //================================================================================
    Route::put('/daftar-pemantauan/{id}', [RiskMonitoringListController::class, 'update']);
    Route::get('/daftar-pemantauan', [RiskMonitoringListController::class, 'index']);
    // Route::get('/daftar-pemantauan/tambah', [RiskMonitoringListController::class, 'create']);
    Route::post('/daftar-pemantauan', [RiskMonitoringListController::class, 'store']);
    Route::get('/daftar-pemantauan/{id}', [RiskMonitoringListController::class, 'index']);
    Route::get('/daftar-pemantauan/{id}/ubah', [RiskMonitoringListController::class, 'edit']);
    Route::delete('/daftar-pemantauan/{id}/hapus', [RiskMonitoringListController::class, 'destroy']);
});

//================
//  Main Views
//=================
//================
//  Exports
//=================
Route::get('/export/identifikasi-risiko/pdf', [ReportController::class, 'identifikasiRisikoPdf']);
Route::get('/export/identifikasi-risiko/excel', [ReportController::class, 'identifikasiRisikoExcel']);
Route::get('/laporan/generate', [ReportController::class, 'generate']);