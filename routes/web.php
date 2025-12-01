<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\LendingRequestController;
use App\Http\Controllers\EquipmentRecordController;
use App\Http\Controllers\ApproverController;
use App\Http\Controllers\SystemAdministratorController;
use App\Http\Controllers\RecordController;

Route::get('/', function () {
    return view('welcome');
});
 
// Borrower Routes - Full CRUD
Route::resource('borrowers', BorrowerController::class);

// Lending Request Routes
Route::resource('lending-requests', LendingRequestController::class);

// Custom lending request actions
Route::post('lending-requests/{lendingRequest}/approve', [LendingRequestController::class, 'approve'])
    ->name('lending-requests.approve');
Route::post('lending-requests/{lendingRequest}/decline', [LendingRequestController::class, 'decline'])
    ->name('lending-requests.decline');
Route::post('lending-requests/{lendingRequest}/cancel', [LendingRequestController::class, 'cancel'])
    ->name('lending-requests.cancel');

// Equipment Record Routes
Route::resource('equipment-records', EquipmentRecordController::class);

// Approver Routes
Route::resource('approvers', ApproverController::class);

// System Administrator Routes
Route::resource('system-administrators', SystemAdministratorController::class);

// Record Routes (Lending Records)
Route::get('records/overdue', [RecordController::class, 'overdue'])
    ->name('records.overdue');
Route::resource('records', RecordController::class, ['only' => ['index', 'show']]);
Route::get('records/{record}/return', [RecordController::class, 'returnForm'])
    ->name('records.return-form');
Route::post('records/{record}/return', [RecordController::class, 'recordReturn'])
    ->name('records.record-return');
