<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardStudentController;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| AUTH / LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('livewire.auth.login');
})->name('home');

Route::get('/login', function () {
    return view('livewire.auth.login');
})->middleware('guest')->name('login');

Route::get('/redirect', function () {
    $role = Auth::user()->access_type;

    if ($role === 'Admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }

    return redirect('login');
})->middleware('auth');

// route landing
Route::get('/', [LandingController::class,'index'])->name('landing');


// Route::post('/login', [AuthController::class, 'login'])->name('login.store');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        Route::prefix('classrooms')->name('classrooms.')->group(function () {
            Route::get('/', [ClassroomController::class, 'index'])->name('index');
            Route::get('/create', [ClassroomController::class, 'create'])->name('create');
            Route::post('/', [ClassroomController::class, 'store'])->name('store');
            Route::get('/{classroom}/edit', [ClassroomController::class, 'edit'])->name('edit');
            Route::put('/{classroom}', [ClassroomController::class, 'update'])->name('update');
            Route::delete('/{classroom}', [ClassroomController::class, 'destroy'])->name('destroy');
            Route::get('/{classroom}', [ClassroomController::class, 'detail'])->name('detail');
        });

        Route::prefix('students')->name('students.')->group(function () {
            Route::get('/', [StudentController::class, 'index'])->name('index');
            Route::get('/create', [StudentController::class, 'create'])->name('create');
            Route::post('/', [StudentController::class, 'store'])->name('store');
            Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
            Route::put('/{student}', [StudentController::class, 'update'])->name('update');
            Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('aspirations')->name('aspirations.')->group(function () {
            Route::get('/', [AspirationController::class, 'index'])->name('index');
            Route::get('/{aspiration}', [AspirationController::class, 'show'])->name('show');
            Route::get('/{aspiration}/edit', [AspirationController::class, 'edit'])->name('edit');
            Route::put('/{aspiration}', [AspirationController::class, 'update'])->name('update');
        });
    });

/*
|--------------------------------------------------------------------------
| STUDENT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Siswa'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [DashboardStudentController::class, 'index'])
            ->name('dashboard');

        Route::prefix('complaints')->name('complaints.')->group(function () {
            Route::get('/', [ComplaintController::class, 'index'])->name('index');
            Route::get('/create', [ComplaintController::class, 'create'])->name('create');
            Route::post('/', [ComplaintController::class, 'store'])->name('store');
            Route::get('/{complaint}', [ComplaintController::class, 'show'])->name('show');
            Route::get('/{complaint}/edit', [ComplaintController::class, 'edit'])->name('edit');
            Route::put('/{complaint}', [ComplaintController::class, 'update'])->name('update');
            Route::delete('/{complaint}', [ComplaintController::class, 'destroy'])->name('destroy');
        });
    });


require __DIR__ . '/settings.php';
