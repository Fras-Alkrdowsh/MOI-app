<?php

use App\Http\Controllers\AchievmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PenIssueController;

use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);

// محمي - يحتاج توكن
Route::group(['middleware' => ['auth:api']], function () {
    Route::post('logout',  [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me',       [AuthController::class, 'me']);
});


Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'مرحبا يا Admin']);
    });
    Route::apiResource('achievments', AchievmentController::class);

    Route::apiResource('users', UserController::class);
    Route::apiResource('branches', BranchController::class);
    Route::apiResource('offices', OfficeController::class);

    Route::put('/update_password/{user}', [UserController::class, 'update_password'])->name('update_password');


});

Route::middleware(['auth:api', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/profile', function () {
        return response()->json(['message' => 'مرحبا يا User']);
    });
    Route::apiResource('achievments', AchievmentController::class);
    Route::apiResource('issues', IssueController::class);
    Route::apiResource('tours', TourController::class);
    Route::apiResource('visits', VisitController::class);
    Route::apiResource('documents', DocumentController::class);
    Route::apiResource('penIssues', PenIssueController::class);

    

});

// السماح لأكثر من دور: admin أو user
Route::group(['middleware' => ['auth:api', 'role:admin,user']], function () {
    Route::get('/shared', function () {
        return response()->json(['message' => 'مضمون لكلا الدورين']);
    });
});

