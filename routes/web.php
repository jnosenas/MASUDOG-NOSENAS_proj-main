<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PaymentTransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\TrainingProgramController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProgressController;
use App\Http\Controllers\UserSubscriptionController;
use App\Http\Controllers\WorkoutLogController;
use App\Http\Controllers\SubscriptionPaymentController;



Route::middleware('guest')->group(function (){

Route::get('/index', [IndexController::class, 'index'])->name('index');

Route::get('/', function () {
    return redirect()->route('index');
});

Route::get('/register', [UserController::class, 'showRegister'])->name('register');
Route::post('/register', [UserController::class, 'register'])->name('register.submit');


Route::get('/login', [UserController::class, 'showLogin'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.submit');
});



Route::middleware('auth')->group(function(){    
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Workout logging routes
    Route::resource('workout-logs', WorkoutLogController::class);

    // Subscription payment routes
    Route::get('/subscription/payment/{plan}', [App\Http\Controllers\SubscriptionPaymentController::class, 'showPaymentForm'])
    ->name('subscription.payment.form');
    Route::post('/subscription/payment/{plan}', [App\Http\Controllers\SubscriptionPaymentController::class, 'submitPayment'])
    ->name('subscription.payment.submit');
    
    // Subscription plan routes
    Route::get('/subscribe', [App\Http\Controllers\SubscriptionPlanController::class, 'index'])
    ->name('subscription.plans');

});

Route::post('/payment/cancel', [UserSubscriptionController::class, 'cancel'])
    ->name('payment.cancel');


Route::get('/logout', [UserController::class, 'logout'])->name('logout  ');
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/index/pending', function() { return view('index.pending_dashboard'); })
    ->name('pending_dashboard');

Route::get('/programs', [TrainingProgramController::class, 'index'])
    ->middleware('auth')
    ->name('programs');

Route::get('/programs/{program}', [TrainingProgramController::class, 'show'])
    ->middleware('auth')
    ->name('programs.show');

Route::post('/programs/{program}/enroll', [TrainingProgramController::class, 'enroll'])
    ->middleware('auth')
    ->name('programs.enroll');

Route::get('/exercises', [ExerciseController::class, 'index'])
    ->middleware('auth')
    ->name('exercises');

Route::get('/exercises/{exercise}', [ExerciseController::class, 'show'])
    ->middleware('auth')
    ->name('exercises.show');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/users', [App\Http\Controllers\Admin\DashboardController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\DashboardController::class, 'editUser'])->name('edit-user');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\DashboardController::class, 'updateUser'])->name('update-user');
    Route::post('/users/{user}/subscription', [App\Http\Controllers\Admin\DashboardController::class, 'updateSubscription'])->name('update-subscription');
    Route::post('/users/{user}/subscription/{subscription}/cancel', [App\Http\Controllers\Admin\DashboardController::class, 'cancelSubscription'])->name('cancel-subscription');
    Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\DashboardController::class, 'toggleUserStatus'])->name('toggle-status');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\DashboardController::class, 'deleteUser'])->name('delete-user');

    
    // Subscription Payment Approval
    Route::get('/pending-payments', [App\Http\Controllers\Admin\DashboardController::class, 'pendingPayments'])->name('pending-payments');
    Route::post('/subscriptions/{subscription}/approve', [App\Http\Controllers\SubscriptionPaymentController::class, 'approvePayment'])->name('subscriptions.approve');
    Route::post('/subscriptions/{subscription}/reject', [App\Http\Controllers\SubscriptionPaymentController::class, 'rejectPayment'])->name('subscriptions.reject');
    Route::post('/subscriptions/bulk-approve', [App\Http\Controllers\SubscriptionPaymentController::class, 'bulkApprove'])->name('subscriptions.bulk-approve');
    
    // Payment Management
    Route::get('/transactions/{transaction}', [App\Http\Controllers\Admin\DashboardController::class, 'viewTransaction'])->name('transactions.view');
    Route::get('/payment-stats', [App\Http\Controllers\Admin\DashboardController::class, 'getPaymentStats'])->name('payment-stats');
    
    // Program Management
    Route::resource('programs', App\Http\Controllers\Admin\ProgramController::class);
    Route::post('/programs/{program}/toggle', [App\Http\Controllers\Admin\ProgramController::class, 'toggleStatus'])->name('programs.toggle');
    
    // Exercise Management
    Route::resource('exercises', App\Http\Controllers\Admin\ExerciseController::class);
});

// Instructor Routes
Route::middleware(['auth', 'instructor'])->prefix('instructor')->name('instructor.')->group(function() {
    Route::get('/dashboard', [App\Http\Controllers\InstructorController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\InstructorController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\InstructorController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\InstructorController::class, 'updateProfile'])->name('profile.update');
    Route::post('/availability', [App\Http\Controllers\InstructorController::class, 'updateAvailability'])->name('availability.update');
    Route::get('/programs', [App\Http\Controllers\InstructorController::class, 'programs'])->name('programs.index');
    Route::get('/programs/{program}', [App\Http\Controllers\InstructorController::class, 'showProgram'])->name('programs.show');
    
    // Student Management
    Route::get('/students', [App\Http\Controllers\InstructorController::class, 'students'])->name('students.index');
    Route::get('/students/{student}', [App\Http\Controllers\InstructorController::class, 'showStudent'])->name('students.show');
    Route::post('/students/{student}/notes', [App\Http\Controllers\InstructorController::class, 'addStudentNote'])->name('students.notes');
    
    // Progress Tracking
    Route::get('/programs/{program}/progress', [App\Http\Controllers\InstructorController::class, 'programProgress'])->name('programs.progress');
    Route::get('/students/{student}/progress', [App\Http\Controllers\InstructorController::class, 'studentProgress'])->name('students.progress');
    
    // Schedule Management
    Route::get('/schedule', [App\Http\Controllers\InstructorController::class, 'schedule'])->name('schedule');
    Route::post('/schedule/appointment', [App\Http\Controllers\InstructorController::class, 'createAppointment'])->name('schedule.appointment');
    Route::put('/schedule/{appointment}', [App\Http\Controllers\InstructorController::class, 'updateAppointment'])->name('schedule.update');
});

// Debug route for testing
Route::get('/debug-user', function() {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'isInstructor' => $user->isInstructor(),
            'hasAdminAccess' => $user->hasAdminAccess(),
        ]);
    }
    return response()->json(['error' => 'Not authenticated']);
});

// Public instructor routes
Route::get('/instructors', [App\Http\Controllers\InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{instructor}', [App\Http\Controllers\InstructorController::class, 'show'])->name('instructors.show');
