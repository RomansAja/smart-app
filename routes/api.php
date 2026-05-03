<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\ObjectiveController;
use App\Http\Controllers\Api\RiskController;
use App\Http\Controllers\Api\RiskReviewController;
use App\Http\Controllers\Api\RiskCategoryController;
use App\Http\Controllers\Api\UserController;
 use App\Http\Controllers\Api\ConsultationController;
 use App\Http\Controllers\Api\RootCauseController;
use App\Http\Controllers\Api\CommunicationController;
use App\Http\Controllers\Api\RiskEventController;
use App\Http\Controllers\Api\RiskControlController;
use App\Http\Controllers\Api\RiskAssessmentController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ===================== PROTECTED BY MIDDLEWARE / AUTH (HARUS LOGIN) =====================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']); // optional cek user

    // ===================== JABATAN / POSITIONS =====================
    Route::prefix('positions')->group(function () {
        Route::get('/get/', [PositionController::class, 'getAllPosition']);
        Route::get('/get/{id}', [PositionController::class, 'getPosition']);
        Route::post('/add', [PositionController::class, 'addPosition']);
        Route::put('/edit/{id}', [PositionController::class, 'editPosition']);
        Route::delete('/delete/{id}', [PositionController::class, 'deletePosition']);
    });

    // ===================== SASARAN / OBJECTIVES =====================
    Route::prefix('objectives')->group(function () {
        Route::get('/get/', [ObjectiveController::class, 'getAllObjective']);
        Route::get('/get/{id}', [ObjectiveController::class, 'getObjective']);
        Route::post('/add', [ObjectiveController::class, 'addObjective']);
        Route::put('/edit/{id}', [ObjectiveController::class, 'editObjective']);
        Route::delete('/delete/{id}', [ObjectiveController::class, 'deleteObjective']);
    });

    // ===================== TINJAUAN RISIKO / RISK-REVIEWS =====================
    Route::prefix('risk-reviews')->group(function () {
        Route::get('/get/', [RiskReviewController::class, 'getAllReview']);
        Route::get('/get/{id}', [RiskReviewController::class, 'getReview']);
        Route::post('/add', [RiskReviewController::class, 'addReview']);
        Route::post('/edit/{id}', [RiskReviewController::class, 'editReview']);
        Route::delete('/delete/{id}', [RiskReviewController::class, 'deleteReview']);
    });

    // ===================== RISIKO / RISKS =====================
    Route::prefix('risks')->group(function () {
        Route::get('/get/', [RiskController::class, 'getAllRisk']);
        Route::get('/get/{id}', [RiskController::class, 'getRisk']);
        Route::post('/add', [RiskController::class, 'addRisk']);
        Route::post('/edit/{id}', [RiskController::class, 'editRisk']);
        Route::delete('/delete/{id}', [RiskController::class, 'deleteRisk']);
    });

    // ===================== KATEGORI RISIKO / RISK-CATEGORIES =====================
    Route::prefix('risk-categories')->group(function () {
        Route::get('/get/', [RiskCategoryController::class, 'getAllCategory']);
        Route::get('/get/{id}', [RiskCategoryController::class, 'getCategory']);
        Route::post('/add', [RiskCategoryController::class, 'addCategory']);
        Route::post('/edit/{id}', [RiskCategoryController::class, 'editCategory']);
        Route::delete('/delete/{id}', [RiskCategoryController::class, 'deleteCategory']);
    });

    // ===================== PENGGUNA / USERS =====================
    Route::prefix('users')->group(function () {
        Route::get('/get/', [UserController::class, 'getAllUser']);
        Route::get('/get/{id}', [UserController::class, 'getUser']);
        Route::post('/add', [UserController::class, 'addUser']);
        Route::post('/edit/{id}', [UserController::class, 'editUser']);
        Route::delete('/delete/{id}', [UserController::class, 'deleteUser']);
    });

    // ===================== KONSULTASI / CONSULTATIONS =====================
    Route::prefix('consultation')->group(function () {
        Route::get('/get/', [ConsultationController::class, 'getAllConsultation']);
        Route::get('/get/{id}', [ConsultationController::class, 'getConsultation']);
        Route::post('/add', [ConsultationController::class, 'addConsultation']);
        Route::post('/edit/{id}', [ConsultationController::class, 'editConsultation']);
        Route::delete('/delete/{id}', [ConsultationController::class, 'deleteConsultation']);
    });

    // ===================== AKAR PENYEBAB / ROOT CAUSES =====================
    Route::prefix('root-causes')->group(function () {
        Route::get('/get/', [RootCauseController::class, 'getAllCause']);
        Route::get('/get/{id}', [RootCauseController::class, 'getCause']);
        Route::post('/add', [RootCauseController::class, 'addCause']);
        Route::post('/edit/{id}', [RootCauseController::class, 'editCause']);
        Route::delete('/delete/{id}', [RootCauseController::class, 'deleteCause']);
    });

   // ===================== KOMUNIKASI / COMMUNICATION =====================
    Route::prefix('communication')->group(function () {
        Route::get('/get/', [CommunicationController::class, 'getAllCommunication']);
        Route::get('/get/{id}', [CommunicationController::class, 'getCommunication']);
        Route::post('/add', [CommunicationController::class, 'addCommunication']);
        Route::post('/edit/{id}', [CommunicationController::class, 'editCommunication']);
        Route::delete('/delete/{id}', [CommunicationController::class, 'deleteCommunication']);
    });

    // ===================== Kejadian Resiko / Risk Events =====================
    Route::prefix('risk-event')->group(function () {
        Route::get('/get/', [RiskEventController::class, 'getAllRiskEvent']);
        Route::get('/get/{id}', [RiskEventController::class, 'getRiskEvent']);
        Route::post('/add', [RiskEventController::class, 'addRiskEvent']);
        Route::post('/edit/{id}', [RiskEventController::class, 'editRiskEvent']);
        Route::delete('/delete/{id}', [RiskEventController::class, 'deleteRiskEvent']);
    });

    // ===================== PENGENDALIAN RISIKO / RISK CONTROLS =====================
    Route::prefix('risk-controls')->group(function () {
        Route::get('/get/', [RiskControlController::class, 'getAllRiskControl']);
        Route::get('/get/{id}', [RiskControlController::class, 'getRiskControl']);
        Route::post('/add', [RiskControlController::class, 'addRiskControl']);
        Route::post('/edit/{id}', [RiskControlController::class, 'editRiskControl']);
        Route::delete('/delete/{id}', [RiskControlController::class, 'deleteRiskControl']);
    });

    // ===================== PENILAIAN RISIKO / RISK ASSESSMENTS =====================
    Route::prefix('risk-assessments')->group(function () {
        Route::get('/get/', [RiskAssessmentController::class, 'getAllAssessment']);
        Route::get('/get/{id}', [RiskAssessmentController::class, 'getAssessment']);
        Route::post('/add', [RiskAssessmentController::class, 'addAssessment']);
        Route::post('/edit/{id}', [RiskAssessmentController::class, 'editAssessment']);
        Route::delete('/delete/{id}', [RiskAssessmentController::class, 'deleteAssessment']);
    });
});