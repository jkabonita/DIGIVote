<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\CollegeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PartyListController;
use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\UserListController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentLookupController;
use App\Http\Controllers\EnrollmentOtpController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;

// This app is page-rendered; explicitly block any direct /api/* access.
Route::prefix('api')->any('{any}', function () {
    abort(404);
})->where('any', '.*');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('elections.index');
    }

    // Get the active election
    $activeElection = \App\Models\Election::where('status', 'live')
        ->where('is_active', true)
        ->first();

    return view('home', [
        'activeElection' => $activeElection
    ]);
});

Route::view('/about', 'about')->name('about');

Route::get('/enrollment-lookup', EnrollmentLookupController::class)
    ->middleware(['web', 'throttle:30,1'])
    ->name('enrollment.lookup');

// TEST ROUTE - Refactored login page
Route::get('/login1', function () {
    return view('auth.login-test');
})->middleware('guest')->name('login.test');

Route::post('/enrollment-otp/send', [EnrollmentOtpController::class, 'send'])
    ->middleware(['web', 'throttle:5,1'])
    ->name('enrollment.otp.send');

Route::post('/enrollment-otp/verify', [EnrollmentOtpController::class, 'verify'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('enrollment.otp.verify');

Route::middleware(['auth'])->group(function () {
    Route::get('/elections', [VotingController::class, 'index'])->name('elections.index');
    Route::get('/voting-complete/{election}', [VotingController::class, 'complete'])->name('elections.complete');
    Route::get('/elections/{election}', [VotingController::class, 'show'])->name('elections.show');
    Route::get('/elections/{election}/confirm', [VotingController::class, 'confirmPage'])->name('elections.confirm.show');
    Route::post('/elections/{election}/confirm', [VotingController::class, 'confirm'])->name('elections.confirm');
    Route::post('/elections/{election}/cast', [VotingController::class, 'cast'])->name('elections.cast');

    Route::get('/results/{election}', [ResultController::class, 'show'])->middleware('admin')->name('results.show');
    Route::get('/results/{election}/export', [ResultController::class, 'exportPdf'])->middleware('admin')->name('results.export');
    Route::get('/results/{election}/export.csv', [ResultController::class, 'export'])->middleware('admin')->name('results.export.csv');
    Route::get('/results/{election}/export-voters.csv', [ResultController::class, 'exportVoterDetails'])->middleware('admin')->name('results.export.voters');
    Route::get('/results/{election}/turnout', [ResultController::class, 'turnout'])->middleware('admin')->name('results.turnout');
});

Route::get('/dashboard', function () {
    return app(DashboardController::class)->index();
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin', 'admin.killcode'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('elections', ElectionController::class);
    Route::post('elections/{election}/publish', [ElectionController::class, 'publish'])->name('elections.publish');
    Route::post('elections/{election}/open', [ElectionController::class, 'open'])->name('elections.open');
    Route::post('elections/{election}/close', [ElectionController::class, 'close'])->name('elections.close');
    Route::post('elections/{election}/unlock', [ElectionController::class, 'unlock'])->name('elections.unlock');
    Route::post('elections/{election}/extend', [ElectionController::class, 'extend'])->name('elections.extend');
    // Avoid 405 if a user navigates directly to the extend URL.
    Route::get('elections/{election}/extend', function ($election) {
        return redirect()->route('admin.elections.show', $election);
    })->name('elections.extend.get');
    Route::resource('positions', PositionController::class);
    Route::resource('colleges', CollegeController::class);
    Route::resource('users', UserController::class);
    Route::resource('party-lists', PartyListController::class);
    Route::resource('platforms', PlatformController::class);
    Route::resource('candidates', CandidateController::class);
    Route::get('user-lists', [UserListController::class, 'index'])->name('user-lists.index');
    Route::post('user-lists', [UserListController::class, 'store'])->name('user-lists.store');
    Route::delete('user-lists/{user_list}', [UserListController::class, 'destroy'])->name('user-lists.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
