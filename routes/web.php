<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\LeaderMiddleware;
use App\Http\Middleware\TeamMiddleware;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeamAuthController;
use App\Http\Controllers\Admins\AdminDashboardController;
use App\Http\Controllers\Admins\AdminUserController;
use App\Http\Controllers\Admins\AdminDivisionController;
use App\Http\Controllers\Admins\AdminTeamController;
use App\Http\Controllers\Admins\AdminCategoryController;
use App\Http\Controllers\Admins\AdminScoreTargetController;
use App\Http\Controllers\Admins\AdminScoreImprovementController;
use App\Http\Controllers\Admins\AdminTemuanController;
use App\Http\Controllers\Admins\AdminProduksiController;
use App\Http\Controllers\Leaders\LeaderDashboardController;
use App\Http\Controllers\Leaders\LeaderScoreTargetController;
use App\Http\Controllers\Leaders\LeaderScoreImprovementController;
use App\Http\Controllers\Leaders\LeaderTemuanController;
use App\Http\Controllers\Leaders\LeaderProduksiController;
use App\Http\Controllers\Teams\TeamDashboardController;
use App\Http\Controllers\Teams\TeamScoreController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ============================
// ADMIN AUTH (users table)
// ============================
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// TEAM AUTH (teams table)
// ============================
Route::prefix('team')->group(function () {
    Route::get('/login', [TeamAuthController::class, 'index'])->name('teams.login');
    Route::post('/login', [TeamAuthController::class, 'login'])->name('teams.login.post');
    Route::get('/logout', [TeamAuthController::class, 'logout'])->name('teams.logout');
});

// ============================
// ADMIN ROUTES (type 1)
// ============================
Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admins.dashboard.index');
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admins.users.index');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admins.users.store');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admins.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admins.users.destroy');
    Route::get('/admin/divisions', [AdminDivisionController::class, 'index'])->name('admins.divisions.index');
    Route::post('/admin/divisions', [AdminDivisionController::class, 'store'])->name('admins.divisions.store');
    Route::put('/admin/divisions/{division}', [AdminDivisionController::class, 'update'])->name('admins.divisions.update');
    Route::delete('/admin/divisions/{division}', [AdminDivisionController::class, 'destroy'])->name('admins.divisions.destroy');
    Route::get('/admin/teams', [AdminTeamController::class, 'index'])->name('admins.teams.index');
    Route::post('/admin/teams', [AdminTeamController::class, 'store'])->name('admins.teams.store');
    Route::put('/admin/teams/{team}', [AdminTeamController::class, 'update'])->name('admins.teams.update');
    Route::delete('/admin/teams/{team}', [AdminTeamController::class, 'destroy'])->name('admins.teams.destroy');
    Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admins.categories.index');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admins.categories.store');
    Route::put('/admin/categories/{category}', [AdminCategoryController::class, 'update'])->name('admins.categories.update');
    Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admins.categories.destroy');
    Route::get('/admin/score-target', [AdminScoreTargetController::class, 'index'])->name('admins.score-target.index');
    Route::get('/admin/score-improvements', [AdminScoreImprovementController::class, 'index'])->name('admins.score-improvements.index');
    Route::get('/admin/temuans', [AdminTemuanController::class, 'index'])->name('admins.temuans.index');
    Route::get('/admin/produksi', [AdminProduksiController::class, 'index'])->name('admins.produksi.index');
    Route::get('/admin/produksi/{division}', [AdminProduksiController::class, 'show'])->name('admins.produksi.show');
});

// ============================
// LEADER ROUTES (type 2)
// ============================
Route::middleware(LeaderMiddleware::class)->group(function () {
    Route::get('/leader/dashboard', [LeaderDashboardController::class, 'index'])->name('leaders.dashboard.index');
    Route::get('/leader/score-target', [LeaderScoreTargetController::class, 'index'])->name('leaders.score-target.index');
    Route::post('/leader/score-target', [LeaderScoreTargetController::class, 'store'])->name('leaders.score-target.store');
    Route::get('/leader/score-improvements', [LeaderScoreImprovementController::class, 'index'])->name('leaders.score-improvements.index');
    Route::post('/leader/score-improvements', [LeaderScoreImprovementController::class, 'store'])->name('leaders.score-improvements.store');
    Route::get('/leader/temuans/search-employee', [LeaderTemuanController::class, 'searchEmployee'])->name('leaders.temuans.search-employee');
    Route::get('/leader/temuans/search-pic', [LeaderTemuanController::class, 'searchPIC'])->name('leaders.temuans.search-pic');
    Route::post('/leader/temuans/rotate', [LeaderTemuanController::class, 'RotateImage'])->name('leaders.temuans.rotate');
    Route::post('/leader/temuans/store-photo', [LeaderTemuanController::class, 'storePhoto'])->name('leaders.temuans.store-photo');
    Route::get('/leader/temuans', [LeaderTemuanController::class, 'index'])->name('leaders.temuans.index');
    Route::post('/leader/temuans', [LeaderTemuanController::class, 'store'])->name('leaders.temuans.store');
    Route::get('/leader/temuans/{id}', [LeaderTemuanController::class, 'show'])->name('leaders.temuans.show');
    Route::put('/leader/temuans/{id}', [LeaderTemuanController::class, 'update'])->name('leaders.temuans.update');
    Route::delete('/leader/temuans/{id}', [LeaderTemuanController::class, 'destroy'])->name('leaders.temuans.destroy');
    Route::get('/leader/produksi', [LeaderProduksiController::class, 'index'])->name('leaders.produksi.index');
});

// ============================
// TEAM ROUTES (type 3)
// ============================
Route::middleware(TeamMiddleware::class)->prefix('team')->group(function () {
    Route::get('/dashboard', [TeamDashboardController::class, 'index'])->name('teams.dashboard.index');
    Route::get('/score', [TeamScoreController::class, 'index'])->name('teams.score.index');
    Route::post('/score', [TeamScoreController::class, 'store'])->name('teams.score.store');
});
