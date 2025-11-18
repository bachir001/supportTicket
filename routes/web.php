<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserAdminController;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

Route::middleware('auth')->group(function(){
  Route::resource('tickets', TicketController::class);
  Route::post('tickets/{ticket}/assign', [AssignmentController::class,'assign'])->middleware('can:assign,ticket');
  Route::post('tickets/{ticket}/comments', [CommentController::class,'store']);
  Route::put('tickets/{ticket}/comments/{comment}', [CommentController::class,'update']);
  Route::delete('tickets/{ticket}/comments/{comment}', [CommentController::class,'destroy']);
  Route::post('tickets/{ticket}/photos', [PhotoController::class,'store']);
  Route::delete('tickets/{ticket}/photos/{photo}', [PhotoController::class,'destroy']);
  Route::get('dashboard', [DashboardController::class,'index'])->name('dashboard')->middleware('can:viewAny,App\\Models\\Ticket');

  // User management (manager only)
  Route::get('users', [UserAdminController::class, 'index'])->name('users.index');
  Route::patch('users/{user}/role', [UserAdminController::class, 'updateRole'])->name('users.updateRole');

  // Profile (Breeze)
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
