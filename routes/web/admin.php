<?php
//use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\Web\admin\UserController;
//use App\Http\Controllers\Web\admin\LoginController;
//use App\Http\Controllers\Web\admin\SkillController;
//use App\Http\Controllers\Web\admin\ClientController;
//use App\Http\Controllers\Web\admin\ReviewController;
//use App\Http\Controllers\Web\admin\ProfileController;
//use App\Http\Controllers\Web\admin\VisitorController;
//use App\Http\Controllers\Web\admin\IpAddressController;
//use App\Http\Controllers\Web\admin\LocationController;
//use App\Http\Controllers\Web\admin\DashboardController;
//use App\Http\Controllers\Web\admin\UserAgentController;
//use App\Http\Controllers\Web\admin\FreelancerController;
//use App\Http\Controllers\Web\admin\AuthAttemptController;
//use App\Http\Controllers\Web\admin\ProposalController;
//use App\Http\Controllers\Web\admin\VerificationController;
//use App\Http\Controllers\Web\admin\WorkController;
//
//
//Route::middleware('guest')
//    ->group(function () {
//        Route::get('login', [LoginController::class, 'create'])->name('login');
//        Route::post('login', [LoginController::class, 'store']);
//    });
//
//Route::middleware('auth')
//    ->group(function () {
//        Route::prefix('admin')
//            ->name('admin.')
//            ->group(function () {
//                Route::get('', [DashboardController::class, 'index'])->name('dashboard');
//                Route::get('ipaddress', [IpAddressController::class, 'index'])->name('ipaddres');
//                Route::get('useragent', [UserAgentController::class, 'index'])->name('useragent');
//                Route::get('authattempt', [AuthAttemptController::class, 'index'])->name('authattempt');
//                Route::get('visitor', [VisitorController::class, 'index'])->name('visitor');
//                Route::get('verification', [VerificationController::class, 'index'])->name('verification');
//                Route::get('user', [UserController::class, 'index'])->name('user');
//                Route::get('client', [ClientController::class, 'index'])->name('client');
//                Route::get('freelancer', [FreelancerController::class, 'index'])->name('freelancer');
//                Route::get('profile', [ProfileController::class, 'index'])->name('profile');
//                Route::get('skill', [SkillController::class, 'index'])->name('skill');
//                Route::get('location', [LocationController::class, 'index'])->name('location');
//                Route::get('review', [ReviewController::class, 'index'])->name('review');
//                Route::get('work', [WorkController::class, 'index'])->name('work');
//                Route::get('proposal', [ProposalController::class, 'index'])->name('proposal');
//
//
//            });
//    });
//
//Route::middleware('auth')
//    ->group(function () {
//        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
//    });
//
//
//
//
//
//
//
//
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Web\Admin\AuthAttemptController;
use App\Http\Controllers\Web\Admin\AuthController;
use App\Http\Controllers\Web\Admin\ClientController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\FreelancerController;
use App\Http\Controllers\Web\Admin\IpAddressController;
use App\Http\Controllers\Web\Admin\LocationController;
use App\Http\Controllers\Web\Admin\ProfileController;
use App\Http\Controllers\Web\Admin\ProposalController;
use App\Http\Controllers\Web\Admin\ReviewController;
use App\Http\Controllers\Web\Admin\SkillController;
use App\Http\Controllers\Web\Admin\UserAgentController;
use App\Http\Controllers\Web\Admin\UserController;
use App\Http\Controllers\Web\Admin\VerificationController;
use App\Http\Controllers\Web\Admin\VisitorController;
use App\Http\Controllers\Web\Admin\WorkController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)
    ->group(function () {
        Route::get('', 'index')->name('home');
    });

Route::middleware('guest')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store']);
    });

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('freelancers', [FreelancerController::class, 'index'])->name('freelancers.index');
        Route::get('works', [WorkController::class, 'index'])->name('works.index');
        Route::get('skills', [SkillController::class, 'index'])->name('skills.index');
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('proposals', [ProposalController::class, 'index'])->name('proposals.index');
        Route::get('profiles', [ProfileController::class, 'index'])->name('profiles.index');
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('locations', [LocationController::class, 'index'])->name('locations.index');
        Route::get('authAttempts', [AuthAttemptController::class, 'index'])->name('authAttempts.index');
        Route::get('ipAddresses', [IpAddressController::class, 'index'])->name('ipAddresses.index');
        Route::get('userAgents', [UserAgentController::class, 'index'])->name('userAgents.index');
        Route::get('verifications', [VerificationController::class, 'index'])->name('verifications.index');
    });

