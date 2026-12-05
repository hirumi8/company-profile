<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->whereNumber('id')->name('projects.show');
Route::get('/profil', [CompanyController::class, 'profile'])->name('company.profile');
Route::get('/armada', [CompanyController::class, 'equipment'])->name('company.equipment');
Route::view('/keselamatan', 'company.safety')->name('company.safety');
Route::get('/kabar', [CompanyController::class, 'journal'])->name('company.journal');
Route::get('/kontak', [CompanyController::class, 'contact'])->name('company.contact');
Route::get('/kabar/{article:slug}', [CompanyController::class, 'article'])->name('company.article');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::get('/equipment/report', [AdminEquipmentController::class, 'report'])->name('equipment.report');
    Route::resource('equipment', AdminEquipmentController::class)->except('show');
    Route::get('/profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});
