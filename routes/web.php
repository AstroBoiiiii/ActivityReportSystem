<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login'); // Redirect to login immediately
});

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

require __DIR__.'/auth.php';


// 🔒 Authenticated routes
Route::middleware(['auth'])->group(function () {

    // 🏠 Dashboard (ROLE-BASED)
    Route::get('/dashboard', function () {
        $user = Auth::user();

        $totalActivities = Activity::count();
        $totalUsers = User::count();
        $myActivities = Activity::where('created_by_user_id', $user->id)->count();

        return view('dashboard', compact('totalActivities', 'totalUsers', 'myActivities'));
    })->name('dashboard');

    // 👤 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 📄 Activities CRUD
    Route::get('/activities', [ActivityController::class, 'index'])->name('activity.index');
    Route::get('/activity/create', [ActivityController::class, 'create'])->name('activity.create');
    Route::post('/activity/store', [ActivityController::class, 'store'])->name('activity.store');
    Route::get('/activity/{id}/edit', [ActivityController::class, 'edit'])->name('activity.edit');
    Route::put('/activity/{id}', [ActivityController::class, 'update'])->name('activity.update');
    Route::delete('/activity/{id}', [ActivityController::class, 'destroy'])->name('activity.destroy');
    Route::get('/activity/{id}', [ActivityController::class, 'show'])->name('activity.show');


    // 📨 Feedback
    Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // Admin-only feedback view (handled in controller logic)
    Route::get('/admin/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
});
