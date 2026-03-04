<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\ClientController;
use App\Http\Middleware\AdminAuth;
use App\Http\Controllers\Client\OrderController;


// Get route example

Route::get('/', function () {
    return view('home');
})->name('welcome');





Route::get('/clienthome', function () {
    return view('client.clienthome');
})->name('clienthome');

Route::get('/about', function () {
    return view('client.about');
})->name('about');

Route::get('/contacts', function () {
    return view('client.contacts');
})->name('contacts');

Route::get('/cart', function () {
    return view('client.cart');
})->name('cart');

Route::get('/clientpurches', function(){
    return view('client.clientpurches');
})->name('clientpurches');


Route::post('/order/store', [OrderController::class, 'store'])->name('order.store')->middleware('auth');
Route::get('/order/index', [OrderController::class, 'index'])->name('order.index')->middleware('auth');





Route::post('client/logout', [ClientAuthController::class, 'Clientlogout'])->name('Clientlogout');

Route::get('/Clientregister', [ClientAuthController::class, 'showClientRegister'])->name('showClientRegister');

Route::get('/clientlogin', [ClientAuthController::class, 'showClientLogin'])->name('showClientLogin');

Route::post('/clientregister', [ClientAuthController::class, 'Clientregister'])->name('Clientregister');

Route::post('/clientlogin', [ClientAuthController::class, 'ClientLogin'])->name('ClientLogin');



Route::post('/admin/logout', [AdminAuthController::class, 'Adminlogout'])->name('Adminlogout');




Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showAdminLogin'])->name('showAdminLogin');

    Route::post('/login', [AdminAuthController::class, 'Adminlogin'])->name('Adminlogin');

    Route::get('/register', [AdminAuthController::class, 'showAdminRegister'])
        ->name('showAdminRegister');

    Route::post('/register', [AdminAuthController::class, 'Adminregister'])
        ->name('Adminregister');


    Route::middleware('admin.auth')->group(function() {
      Route::resource('posts', PostController::class);
});



});







/* POST route example for form submission */
Route::post("/formsubmitted", function (Request $request) {

    $request->validate([
        'fullname' => 'required|min:3|max:30',
        'email' => 'required|min:3|max:30|email',
    ]);

    $fullname = $request->input("fullname");
    $email = $request->input("email");

    return "Your full name is {$request->input('fullname')}, and your email is $email!";
})->name("formsubmitted");

