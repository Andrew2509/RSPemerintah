<?php

use Illuminate\Support\Facades\Route;

Route::get('/', App\Livewire\Dashboard::class)->name('dashboard');
Route::get('/patients', App\Livewire\PatientList::class)->name('patients.index');
Route::get('/patients/register', App\Livewire\PatientRegistration::class)->name('patients.register');
Route::get('/patients/{id}', App\Livewire\PatientDetail::class)->name('patients.show');
Route::get('/patients/{id}/edit', App\Livewire\PatientEdit::class)->name('patients.edit');
Route::get('/patients/{id}/triage', App\Livewire\TriageForm::class)->name('patients.triage');
Route::get('/qr-scanner', App\Livewire\QRWristbandScanner::class)->name('qr.scanner');
Route::get('/staff', App\Livewire\StaffManagement::class)->name('staff.index');
Route::get('/shifts', App\Livewire\ShiftManagement::class)->name('shifts.index');
Route::get('/rooms', App\Livewire\RoomManagement::class)->name('rooms.index');
Route::get('/lab-orders', App\Livewire\LabOrderManagement::class)->name('lab.orders');
Route::get('/lab-tracking', App\Livewire\LabSampleTracking::class)->name('lab.tracking');
Route::get('/health-dashboard', App\Livewire\HealthDashboard::class)->name('health.dashboard');
Route::get('/health-reports', App\Livewire\HealthReport::class)->name('health.reports');
Route::get('/government-bridge', App\Livewire\GovernmentBridge::class)->name('government.bridge');
Route::get('/security-audit', App\Livewire\SecurityAudit::class)->name('security.audit');
Route::get('/payroll', App\Livewire\PayrollManager::class)->name('payroll.manager');

// Pharmacy Routes
Route::get('/prescriptions', App\Livewire\PrescriptionManagement::class)->name('prescriptions.index');
Route::get('/prescriptions/{id}/validate', App\Livewire\PrescriptionValidation::class)->name('prescriptions.validate');
