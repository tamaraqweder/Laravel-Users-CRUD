<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
 
 Auth::routes();

 Route::get('/',[UserController::class,'index']) ->middleware('role:admin');;
Route::get('usercreate',[UserController::class,'create'])->name('createUser');
Route::post('userstore',[UserController::class,'store'])->name('storeUser');
Route::get('useredit/{id}',[UserController::class,'edit'])->name('editUser');
Route::put('userupdate/{id}', [UserController::class, 'update'])->name('updateUser');
Route::delete('userdelete/{id}',[UserController::class,'destroy'])->name('deleteUser');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->group(
    function () {

    Route::get('admin/dashboard', function () {
        return view('admin.index');
    });

});


Route::middleware(['auth', 'role:employee'])->group(function () {

    Route::get('employee/dashboard', function () {
        return view('employee.index');
    });

});
