<?php

use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\BridgeController;
use Illuminate\Support\Facades\Route;

Route::get('patients', [PatientController::class, 'index']);

Route::prefix('bridge')->group(function () {
    Route::get('bpjs/peserta', [BridgeController::class, 'peserta']);
    Route::post('bpjs/klaim', [BridgeController::class, 'klaim']);
    Route::get('bpjs/monitoring-klaim', [BridgeController::class, 'monitoringKlaim']);

    Route::get('sisrute/referral-masuk', [BridgeController::class, 'referralMasuk']);
    Route::post('sisrute/referral-keluar', [BridgeController::class, 'referralKeluar']);
    Route::put('sisrute/referral/{id}/status', [BridgeController::class, 'updateReferralStatus']);

    Route::get('satusehat/patient', [BridgeController::class, 'satusehatPatient']);
    Route::post('satusehat/encounter', [BridgeController::class, 'satusehatEncounter']);
    Route::post('satusehat/condition', [BridgeController::class, 'satusehatCondition']);
    Route::post('satusehat/observation', [BridgeController::class, 'satusehatObservation']);
    Route::post('satusehat/medication', [BridgeController::class, 'satusehatMedication']);
});

