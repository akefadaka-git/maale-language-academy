<?php
use Illuminate\Support\Facades\Route;
use Modules\Health\Http\Controllers\HealthController;
use Modules\Curriculum\Http\Controllers\CurriculumManifestController;
use Modules\Synchronization\Http\Controllers\SyncOperationController;
use Modules\Certificates\Http\Controllers\CertificateVerificationController;
Route::get('/v1/health', HealthController::class);
Route::get('/v1/curriculum/manifest', CurriculumManifestController::class);
Route::get('/v1/certificates/{verificationId}', CertificateVerificationController::class)->where('verificationId','[A-Za-z0-9_-]{20,128}');
Route::middleware('auth:sanctum')->post('/v1/sync/operations', SyncOperationController::class);
