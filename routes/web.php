<?php

use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\CriteriaController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\SawController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Member\AttendanceController;
use App\Http\Controllers\Member\RankingController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::get('/periods', [PeriodController::class, 'index'])->name('periods.index');
    Route::post('/periods', [PeriodController::class, 'store'])->name('periods.store');
    Route::patch('/periods/{period}/activate', [PeriodController::class, 'activate'])->name('periods.activate');
    Route::delete('/periods/{period}', [PeriodController::class, 'destroy'])->name('periods.destroy');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/template', [MemberController::class, 'downloadTemplate'])->name('members.template');
    Route::post('/members/import', [MemberController::class, 'import'])->name('members.import');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('/criteria', [CriteriaController::class, 'index'])->name('criteria.index');
    Route::put('/criteria/weights', [CriteriaController::class, 'updateWeights'])->name('criteria.weights');
    Route::put('/criteria/{criterion}/sub', [CriteriaController::class, 'updateSubCriteria'])->name('criteria.sub');

    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{session}/refresh-qr', [SessionController::class, 'refreshQr'])->name('sessions.refresh-qr');
    Route::get('/sessions/{session}/attendees', [SessionController::class, 'attendees'])->name('sessions.attendees');
    Route::post('/sessions/{session}/manual-attendance', [SessionController::class, 'manualAttendance'])->name('sessions.manual');
    Route::patch('/sessions/{session}/toggle', [SessionController::class, 'toggleStatus'])->name('sessions.toggle');
    Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');

    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::post('/assessments/sync-attendance', [AssessmentController::class, 'syncAttendance'])->name('assessments.sync');

    Route::get('/saw', [SawController::class, 'index'])->name('saw.index');
    Route::post('/saw/calculate', [SawController::class, 'calculate'])->name('saw.calculate');
    Route::get('/saw/export-pdf', [SawController::class, 'exportPdf'])->name('saw.pdf');
});

Route::middleware(['auth', 'role:anggota'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'member'])->name('dashboard');
    Route::get('/scan', [AttendanceController::class, 'showScanner'])->name('scan');
    Route::post('/scan', [AttendanceController::class, 'submitScan'])->name('scan.submit');
    Route::get('/attendances', [AttendanceController::class, 'history'])->name('attendances');
    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking');
});
