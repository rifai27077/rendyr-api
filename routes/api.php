<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Upload Route
Route::post('/upload', [UploadController::class, 'upload']);

// Analytics Routes
Route::get('/analytics', [AnalyticsController::class, 'index']);
Route::post('/track', [AnalyticsController::class, 'track']);

// Settings Routes
Route::get('/settings', [SettingController::class, 'index']);
Route::get('/settings/{key}', [SettingController::class, 'show']);
Route::post('/settings', [SettingController::class, 'store']);
Route::post('/settings/bulk', [SettingController::class, 'updateBulk']);

// API Resources for CRUD
Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('banners', BannerController::class);
Route::apiResource('testimonials', TestimonialController::class);
Route::apiResource('faqs', FaqController::class);
