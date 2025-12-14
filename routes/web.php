<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('patientdashboard/', fn() => view('patientdashboard.patientdashboard'))->middleware('auth');
Route::get('patientdashboard/my-vaccinations', fn() => view('patientdashboard.my-vaccinations'))->middleware('auth');
Route::get('patientdashboard/appointments', fn() => view('patientdashboard.appointments'))->middleware('auth');
Route::get('patientdashboard/healthcare-providers', fn() => view('patientdashboard.healtcareproviders'))->middleware('auth');
Route::get('patientdashboard/family-members', fn() => view('patientdashboard.family-members'))->middleware('auth');
Route::get('patientdashboard/reminders', fn() => view('patientdashboard.reminders'))->middleware('auth');
Route::get('patientdashboard/medical-records', fn() => view('patientdashboard.medicalrecords'))->middleware('auth');
Route::get('patientdashboard/help-reports', fn() => view('patientdashboard.help&reports'))->middleware('auth');
Route::get('patientdashboard/settings', fn() => view('patientdashboard.settings'))->middleware('auth');
Route::get('patientdashboard/logout', [AuthController::class, 'logout'])->name('patient.logout');
Route::get('admindashboard/', fn() => view('Admindashboard.admindashboard'))->middleware('auth')->name('admin.dashboard');
Route::get('admindashboard/patient-management', fn() => view('Admindashboard.patientmanagement'))->middleware('auth');
Route::get('admindashboard/vaccination-records', fn() => view('Admindashboard.vaccinationrecords'))->middleware('auth');
Route::get('admindashboard/appointments', fn() => view('Admindashboard.appointmenst'))->middleware('auth');
Route::get('admindashboard/healthcare-providers', fn() => view('Admindashboard.healthcareproviders'))->middleware('auth');
Route::get('admindashboard/vaccine-inventory', fn() => view('Admindashboard.vaccineinventory'))->middleware('auth');
Route::get('admindashboard/reports-analytics', fn() => view('Admindashboard.reportsa&analytics'))->middleware('auth');
Route::get('admindashboard/notifications', fn() => view('Admindashboard.notifications'))->middleware('auth');
Route::get('admindashboard/settings', fn() => view('Admindashboard.settings'))->middleware('auth');
Route::get('admindashboard/help-support', fn() => view('Admindashboard.help&support'))->middleware('auth');
Route::get('admindashboard/logout', [AuthController::class, 'logout'])->name('admin.logout');