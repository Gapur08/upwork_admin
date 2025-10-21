<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthAttemptController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\IpAddressController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserAgentController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\WorkController;


Route::controller(HomeController::class)
    ->group(function () {
        Route::get('', 'index')->name('home');
    });

Route::get('/auth attempts', [AuthAttemptController::class, 'index'])->name('authattempt.index');
Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
Route::get('/freelancers', [FreelancerController::class, 'index'])->name('freelancers.index');
Route::get('/addresses', [IpAddressController::class, 'index'])->name('ipaddresses.index');
Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');
Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/user agents', [UserAgentController::class, 'index'])->name('useragents.index');
Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
Route::get('/visitors', [VisitorController::class, 'index'])->name('visitors.index');
Route::get('/works', [WorkController::class, 'index'])->name('works.index');
