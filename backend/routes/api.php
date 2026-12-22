<?php

use Illuminate\Support\Facades\Route;
use Modules\Health\Http\Controllers\HealthController;
use Modules\Curriculum\Http\Controllers\CurriculumManifestController;
use Modules\Synchronization\Http\Controllers\SyncOperationController;
use Modules\Certificates\Http\Controllers\CertificateVerificationController;
use Modules\Authorization\Http\Controllers\RoleCatalogController;
use Modules\Authorization\Http\Controllers\CurriculumReviewQueueController;
use Modules\Authorization\Http\Controllers\CurriculumPublicationQueueController;
use Modules\Authorization\Http\Controllers\RoleProvisioningController;

Route::get('/v1/health', HealthController::class);
Route::get('/v1/curriculum/manifest', CurriculumManifestController::class);
Route::get('/v1/certificates/{verificationId}', CertificateVerificationController::class)
    ->where('verificationId', '[A-Za-z0-9_-]{20,128}');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/v1/sync/operations', SyncOperationController::class)
        ->middleware('permission:learner.sync');

    Route::get('/v1/admin/authorization/roles', RoleCatalogController::class)
        ->middleware('permission:authorization.roles.read');

    Route::get('/v1/admin/curriculum/review-queue', CurriculumReviewQueueController::class)
        ->middleware('permission:content.review');

    Route::get('/v1/admin/curriculum/publication-queue', CurriculumPublicationQueueController::class)
        ->middleware('permission:content.publish');

    Route::post('/v1/admin/users/{userId}/roles', [RoleProvisioningController::class, 'assign'])
        ->where('userId', '[0-9a-fA-F-]{36}')
        ->middleware('permission:authorization.roles.assign');

    Route::delete('/v1/admin/users/{userId}/roles/{roleKey}', [RoleProvisioningController::class, 'revoke'])
        ->where('userId', '[0-9a-fA-F-]{36}')
        ->where('roleKey', '[a-z][a-z0-9_]{0,79}')
        ->middleware('permission:authorization.roles.assign');
});
